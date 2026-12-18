"""Publish an already signed OPSHUB release from a trusted publisher."""
import argparse
import datetime
import hashlib
import json
import os
import pathlib
import re
import ssl
import subprocess
import tempfile
import time
import urllib.error
import urllib.parse
import urllib.request


REPO = 'KE8VPC/opshub-releases'
API = 'https://api.github.com/repos/' + REPO
ASSETS = 'https://github.com/' + REPO + '/releases/download/'
ROOT = pathlib.Path(__file__).resolve().parents[2]

VERIFY_PHP = r"""
require 'app/Updates/Trust.php';
require 'app/Updates/Package.php';
$defaults = require 'config/defaults.php';
$key = base64_decode($defaults['updates']['public_key'], true);
$raw = file_get_contents($argv[1]);
if (strlen($raw)>1048576) throw new RuntimeException('Feed is too large.');
if (isset($argv[2])) {
    $offer = App\Updates\Trust::feed($raw,$key,0,time());
    App\Updates\Package::inspect($argv[2],$key,$offer);
} else {
    $envelope = App\Updates\Trust::json($raw);
    $offer = App\Updates\Trust::signed(base64_decode($envelope['payload'],true),base64_decode($envelope['signature'],true),$key);
    App\Updates\Trust::offer($offer,0,min(time(),$offer['expires']));
}
echo json_encode($offer,JSON_THROW_ON_ERROR);
"""


def verify_feed(path, archive=None):
    extensions = ['-d', 'extension=zip', '-d', 'extension=sodium'] if os.name == 'nt' else []
    args = ['php', *extensions, '-r', VERIFY_PHP, str(path)]
    if archive is not None:
        args.append(str(archive))
    result = subprocess.check_output(args, cwd=ROOT)
    return json.loads(result)


def credential():
    token = os.environ.get('GH_TOKEN')
    if token:
        return token
    try:
        result = subprocess.run(
            ['git', 'credential', 'fill'], input='protocol=https\nhost=github.com\n\n',
            env={**os.environ, 'GIT_TERMINAL_PROMPT': '0', 'GCM_INTERACTIVE': 'Never'},
            text=True, capture_output=True, check=True,
        )
        fields = dict(line.split('=', 1) for line in result.stdout.splitlines() if '=' in line)
        return fields['password']
    except (subprocess.CalledProcessError, KeyError):
        raise RuntimeError('Sign in to Git Credential Manager or provide a release publishing token in GH_TOKEN.') from None


class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, request, response, code, message, headers, new_url):
        return None


RETRY_DELAY_SECONDS = 20


def retryable(error):
    # Server-side hiccups, rate limits and dropped connections are worth one more try.
    # Other 4xx responses (bad token, missing permission) are real problems and fail at once.
    if isinstance(error, urllib.error.HTTPError):
        return error.code == 429 or error.code >= 500
    return isinstance(error, (urllib.error.URLError, TimeoutError, ConnectionError))


def retry_once(action):
    try:
        return action()
    except Exception as error:
        if not retryable(error):
            raise
        detail = f'HTTP {error.code}' if isinstance(error, urllib.error.HTTPError) else type(error).__name__
        print(f'GitHub request failed ({detail}); retrying once in {RETRY_DELAY_SECONDS}s to confirm.', flush=True)
        time.sleep(RETRY_DELAY_SECONDS)
        return action()


class PublicAssetRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, request, response, code, message, headers, new_url):
        target = urllib.parse.urlsplit(new_url)
        if (request.host != 'github.com' or code != 302 or
                target.scheme != 'https' or target.netloc != 'release-assets.githubusercontent.com'):
            return None
        return super().redirect_request(request, response, code, message, headers, new_url)


class GitHub:
    def __init__(self, token, ca_file):
        self.tls = ssl.create_default_context(cafile=ca_file)
        self.api = urllib.request.build_opener(NoRedirect(), urllib.request.HTTPSHandler(context=self.tls))
        self.public = urllib.request.build_opener(PublicAssetRedirect(), urllib.request.HTTPSHandler(context=self.tls))
        self.headers = {'User-Agent': 'OPSHUB-Release-Publisher', 'Accept': 'application/vnd.github+json',
                        'Authorization': 'Bearer ' + token}

    def request(self, path, body=None, method='GET', content_type='application/json', missing=False):
        url = API + path if path.startswith('/') or not path else path
        if url != API and not url.startswith((API + '/', 'https://uploads.github.com/repos/' + REPO + '/releases/')):
            raise RuntimeError('Unexpected GitHub publishing endpoint.')
        if isinstance(body, dict):
            body = json.dumps(body).encode()
        req = urllib.request.Request(url, data=body, method=method,
                                     headers={**self.headers, 'Content-Type': content_type})
        try:
            return retry_once(lambda: self._json(req))
        except urllib.error.HTTPError as error:
            if missing and error.code == 404:
                return None
            raise RuntimeError(f'GitHub {method} failed (HTTP {error.code}).') from None

    def _json(self, req):
        with self.api.open(req, timeout=60) as response:
            return json.load(response)

    def release(self, tag):
        return self.request('/releases/tags/' + tag, missing=True)

    def assets(self, release):
        # GitHub may paginate a long-lived channel containing many older upgrade hops.
        result = {}
        for page in range(1, 11):
            assets = self.request(f"/releases/{release['id']}/assets?per_page=100&page={page}")
            result.update((asset['name'], asset) for asset in assets)
            if len(assets) < 100:
                return result
        raise RuntimeError('The channel contains too many assets.')

    def public_asset(self, tag, name):
        # Public reads carry no GitHub credentials across the asset redirect.
        # Channel asset names are mutable. A fresh URL avoids a cached redirect
        # to an older asset; callers still verify the API digest and signature.
        url = ASSETS + f'{tag}/{name}?opshub_check={time.time_ns()}'
        request = urllib.request.Request(url, headers={'Cache-Control': 'no-cache'})
        def read():
            with self.public.open(request, timeout=30) as response:
                return response.read(1048577)
        data = retry_once(read)
        if len(data) > 1048576:
            raise RuntimeError('Remote feed is too large.')
        return data

    def create(self, tag, name, notes, draft, prerelease):
        return self.request('/releases', {'tag_name': tag, 'name': name, 'body': notes,
                                         'draft': draft, 'prerelease': prerelease, 'make_latest': 'false'}, 'POST')

    def upload(self, release, name, data, content_type):
        url = release['upload_url'].split('{', 1)[0] + '?name=' + name
        asset = self.request(url, data, 'POST', content_type)
        require_digest(asset, hashlib.sha256(data).hexdigest())
        return asset

    def publish(self, release):
        return self.request(f"/releases/{release['id']}", {'draft': False, 'make_latest': 'false'}, 'PATCH')

    def rename(self, asset, name):
        return self.request(f"/releases/assets/{asset['id']}", {'name': name}, 'PATCH')


def require_digest(asset, expected):
    if not asset or asset.get('state') != 'uploaded' or asset.get('digest') != 'sha256:' + expected:
        raise RuntimeError('A GitHub release asset is missing or has an unexpected digest.')


def verify_public_feed(github, channel, name, data):
    # The immutable asset digest can be current before GitHub's public tag URL catches up.
    for attempt in range(6):
        try:
            if github.public_asset(channel, name) == data:
                return
        except urllib.error.HTTPError as error:
            if error.code != 404:
                raise
        if attempt < 5:
            time.sleep(2)
    raise RuntimeError(f'GitHub accepted {name}, but its public URL has not caught up. Recheck before retrying publication.')


def read_offer(github, channel, name, asset, directory=None):
    raw = github.public_asset(channel, name)
    require_digest(asset, hashlib.sha256(raw).hexdigest())
    if directory is not None:
        path = directory / name
        path.write_bytes(raw)
        return verify_feed(path)
    with tempfile.TemporaryDirectory(prefix='opshub-feed-') as tmp:
        path = pathlib.Path(tmp) / name
        path.write_bytes(raw)
        return verify_feed(path)


def same_package(first, second):
    return all(first[field] == second[field] for field in
               ('base_build', 'build', 'version', 'sequence', 'manifest_sha256', 'package_sha256', 'package_url'))


def package_tag(offer, bridge=False):
    normal = f"build-{offer['build']}"
    alternate = f"{normal}-from-{offer['base_build']}"
    allowed_tags = (normal, alternate) if bridge is None else (alternate if bridge else normal,)
    for tag in allowed_tags:
        if offer['package_url'] == ASSETS + tag + '/release.zip':
            return tag
    raise RuntimeError('The signed package URL must match its exact GitHub build tag.')


def verified_local_bytes(feed_file, archive, offer):
    feed_bytes = feed_file.read_bytes()
    archive_bytes = archive.read_bytes()
    if (hashlib.sha256(archive_bytes).hexdigest() != offer['package_sha256']
            or verify_feed(feed_file, archive) != offer or feed_file.read_bytes() != feed_bytes):
        raise RuntimeError('Local release files changed during review.')
    return feed_bytes, archive_bytes


def publish_package(github, tag, offer, archive_bytes):
    release = github.create(tag, f"OPSHUB {tag}", offer.get('notes', ''), True, True)
    github.upload(release, 'release.zip', archive_bytes, 'application/zip')
    github.publish(release)


def mark_stable_package(github, tag, offer):
    # Only call after the exact package has been verified on the Stable channel.
    release = github.release(tag)
    if not release or release['draft']:
        raise RuntimeError('The Stable package is not published.')
    require_digest(github.assets(release).get('release.zip'), offer['package_sha256'])
    latest = github.request('/releases/latest', missing=True)
    if release.get('prerelease') is False and latest and latest.get('tag_name') == tag:
        return
    github.request(f"/releases/{release['id']}", {'prerelease': False, 'make_latest': 'true'}, 'PATCH')
    verified = github.release(tag)
    latest = github.request('/releases/latest', missing=True)
    if (not verified or verified['draft'] or verified.get('prerelease') is not False
            or not latest or latest.get('tag_name') != tag):
        raise RuntimeError('Stable feed is published, but the GitHub release label was not updated. Retry the same Stable publication.')
    require_digest(github.assets(verified).get('release.zip'), offer['package_sha256'])
    print('Verified Stable GitHub release label; package bytes unchanged.')


def replace_feed(github, release, name, current, backup_name, data):
    digest = hashlib.sha256(data).hexdigest()
    pending_name = f"candidate-{name.removesuffix('.json')}-{digest[:16]}.json"
    assets = github.assets(release)
    if assets.get(name, {}).get('id') != current['id']:
        raise RuntimeError(f'{name} changed while preparing its replacement.')
    if backup_name in assets:
        raise RuntimeError('Release history already uses the prior asset name.')
    if pending_name in assets:
        pending = assets[pending_name]
        require_digest(pending, digest)
    else:
        pending = github.upload(release, pending_name, data, 'application/json')
    if github.assets(release).get(name, {}).get('id') != current['id']:
        raise RuntimeError(f'{name} changed while preparing its replacement.')
    previous = github.rename(current, backup_name)
    try:
        github.rename(pending, name)
    except RuntimeError:
        if name not in github.assets(release):
            github.rename(previous, name)
        raise
    require_digest(github.assets(release).get(name), digest)


def refresh_feed(path, key, directory):
    args = ['-d', 'extension=sodium'] if os.name == 'nt' else []
    subprocess.run(['php', *args, 'tools/dev/publish-application-release.php', '--refresh-feed=' + str(path),
                    '--key=' + str(key), '--output=' + str(directory)], cwd=ROOT, check=True, stdout=subprocess.DEVNULL)
    return directory / 'stable.json'


def refresh_channel(github, channel, within_days, key, apply):
    repo = github.request('')
    if repo['private'] or repo['full_name'] != REPO:
        raise RuntimeError('The public distribution repository could not be verified.')
    release = github.release(channel)
    if not release or release['draft']:
        raise RuntimeError('Publish this channel before refreshing it.')
    assets = github.assets(release)
    if 'latest.json' not in assets:
        raise RuntimeError('The channel is missing latest.json.')
    names = [name for name in assets if name == 'latest.json' or re.fullmatch(r'from-[1-9][0-9]*\.json', name)]
    if len(names) > 100:
        raise RuntimeError('Refresh supports up to 100 active upgrade hops per channel.')
    now = int(time.time())
    selected = []
    expiries = []
    with tempfile.TemporaryDirectory(prefix='opshub-channel-refresh-') as tmp:
        directory = pathlib.Path(tmp)
        for name in sorted(names, key=lambda name: (name == 'latest.json', name)):
            offer = read_offer(github, channel, name, assets[name], directory)
            if name not in ('latest.json', f"from-{offer['base_build']}.json"):
                raise RuntimeError(f'{name} does not match its signed base build.')
            expiries.append(offer['expires'])
            if offer['expires'] > now + within_days * 86400:
                continue
            tag = package_tag(offer, bridge=None)
            package = github.release(tag)
            if not package or package['draft']:
                raise RuntimeError(f'{name} refers to an unpublished ZIP.')
            require_digest(github.assets(package).get('release.zip'), offer['package_sha256'])
            selected.append((name, offer))
            print(f"{channel.title()}: renew {name} ({offer['base_build']} -> {offer['build']}).")
        if not selected:
            next_expiry = datetime.datetime.fromtimestamp(min(expiries), datetime.timezone.utc)
            print(f'{channel.title()}: no signed feeds need renewal. Earliest expiry: {next_expiry:%Y-%m-%d %H:%M} UTC.')
        if not apply:
            return
        # Sign and verify every candidate before changing the GitHub channel.
        replacements = []
        for index, (name, offer) in enumerate(selected):
            refreshed = refresh_feed(directory / name, key, directory / f'signed-{index}')
            candidate = verify_feed(refreshed)
            if ({k: v for k, v in candidate.items() if k != 'expires'} !=
                    {k: v for k, v in offer.items() if k != 'expires'} or
                    not offer['expires'] < candidate['expires'] <= now + 1209600):
                raise RuntimeError(f'The renewed feed changes unrelated fields or has an invalid expiry: {name}.')
            replacements.append((name, offer, refreshed.read_bytes()))
        for name, offer, data in replacements:
            prior_name = f"previous-{name.removesuffix('.json')}-{offer['expires']}.json"
            replace_feed(github, release, name, assets[name], prior_name, data)
            verify_public_feed(github, channel, name, data)
        if selected:
            print(f'Verified {len(selected)} renewed public feeds.')


def publication(github, channel, feed_file, archive, apply):
    offer = verify_feed(feed_file, archive)
    build, base = offer['build'], offer['base_build']
    tag = package_tag(offer)
    repository = github.request('')
    if repository['private'] or repository['full_name'] != REPO:
        raise RuntimeError('The public distribution repository could not be verified.')
    release = github.release(tag)
    if release:
        if release['draft']:
            raise RuntimeError('This build already exists as a draft. Inspect it before publishing.')
        require_digest(github.assets(release).get('release.zip'), offer['package_sha256'])
    if channel == 'stable':
        preview = github.release('preview')
        preview_assets = github.assets(preview) if preview else {}
        name = f'from-{base}.json' if f'from-{base}.json' in preview_assets else 'latest.json'
        if not release or name not in preview_assets or not same_package(read_offer(github, 'preview', name, preview_assets[name]), offer):
            raise RuntimeError('Stable promotion requires the same package to be published on Preview first.')
    selected = github.release(channel)
    assets = github.assets(selected) if selected else {}
    if selected and selected['draft']:
        raise RuntimeError('This channel already exists as a draft. Inspect it before publishing.')
    latest = assets.get('latest.json')
    if selected and not latest:
        raise RuntimeError('The existing channel has no latest.json. Inspect its assets before publishing.')
    if latest:
        current = read_offer(github, channel, 'latest.json', latest)
        if same_package(current, offer):
            action = 'refresh' if offer['expires'] > current['expires'] else 'already published'
        elif current['build'] != base or offer['sequence'] <= current['sequence']:
            raise RuntimeError('The candidate must start at the current channel build and advance its sequence.')
        else:
            action = 'advance'
    else:
        action = 'initialize'
    print(f'{channel.title()}: {action} {base} -> {build} in {REPO}.')
    if not apply:
        return
    if action == 'already published':
        if channel == 'stable':
            mark_stable_package(github, tag, offer)
        return
    feed_bytes, archive_bytes = verified_local_bytes(feed_file, archive, offer)
    if not release:
        publish_package(github, tag, offer, archive_bytes)
    if not selected:
        selected = github.create(channel, f'OPSHUB {channel.title()} channel', '', True, channel == 'preview')
        github.upload(selected, 'latest.json', feed_bytes, 'application/json')
        github.publish(selected)
    else:
        previous_name = f"from-{current['base_build']}.json" if action == 'advance' else f"previous-{build}-{current['expires']}.json"
        replace_feed(github, selected, 'latest.json', latest, previous_name, feed_bytes)
    published = github.release(channel)
    require_digest(github.assets(published).get('latest.json'), hashlib.sha256(feed_bytes).hexdigest())
    verify_public_feed(github, channel, 'latest.json', feed_bytes)
    if channel == 'stable':
        mark_stable_package(github, tag, offer)
    print('Public signed update feed verified.')


def publish_bridge(github, channel, feed_file, archive, apply, repair=False):
    offer = verify_feed(feed_file, archive)
    tag = package_tag(offer, bridge=True)
    repo = github.request('')
    if repo['private'] or repo['full_name'] != REPO:
        raise RuntimeError('The public distribution repository could not be verified.')
    release = github.release(channel)
    if not release or release['draft']:
        raise RuntimeError('Publish the channel before adding a bridge.')
    assets = github.assets(release)
    latest = assets.get('latest.json')
    if not latest:
        raise RuntimeError('The channel is missing latest.json.')
    current = read_offer(github, channel, 'latest.json', latest)
    if (offer['build'], offer['version'], offer['sequence']) != (current['build'], current['version'], current['sequence']):
        raise RuntimeError('A bridge must end at the current channel build and sequence.')
    if offer['base_build'] == current['base_build']:
        raise RuntimeError('The main update already serves this base build.')
    name = f"from-{offer['base_build']}.json"
    package = github.release(tag)
    if package:
        if package['draft']:
            raise RuntimeError('This bridge package already exists as a draft.')
        require_digest(github.assets(package).get('release.zip'), offer['package_sha256'])
    if channel == 'stable':
        preview = github.release('preview')
        preview_assets = github.assets(preview) if preview else {}
        if not package or name not in preview_assets or not same_package(read_offer(github, 'preview', name, preview_assets[name]), offer):
            raise RuntimeError('Stable requires the same bridge to be published on Preview.')
    prior_offer = None
    if name in assets:
        prior_offer = read_offer(github, channel, name, assets[name])
        if package and same_package(prior_offer, offer):
            print(f'{channel.title()}: {name} is already published.')
            return
        if (not repair or prior_offer['base_build'] != offer['base_build']
                or prior_offer['build'] >= offer['build'] or prior_offer['sequence'] >= offer['sequence']):
            raise RuntimeError('This base build already has a different upgrade route.')
    elif repair:
        raise RuntimeError('A repaired bridge requires an existing older signed route.')
    print(f"{channel.title()}: {'repair' if prior_offer else 'add'} {name} ({offer['base_build']} -> {offer['build']}).")
    if not apply:
        return
    feed_bytes, archive_bytes = verified_local_bytes(feed_file, archive, offer)
    if not package:
        publish_package(github, tag, offer, archive_bytes)
    current_assets = github.assets(release)
    if (current_assets.get('latest.json', {}).get('id') != latest['id']
            or (current_assets.get(name, {}).get('id') != assets.get(name, {}).get('id'))):
        raise RuntimeError('The channel changed while preparing the bridge.')
    if prior_offer:
        backup_name = f"superseded-from-{offer['base_build']}-to-{prior_offer['build']}.json"
        replace_feed(github, release, name, assets[name], backup_name, feed_bytes)
    else:
        github.upload(release, name, feed_bytes, 'application/json')
    verify_public_feed(github, channel, name, feed_bytes)
    print('Public signed bridge verified.')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('release_directory', nargs='?', type=pathlib.Path, help='Folder containing stable.json and release.zip')
    parser.add_argument('--channel', required=True, choices=('preview', 'stable'))
    parser.add_argument('--apply', action='store_true', help='Publish after verification. Omit for a read-only preview.')
    parser.add_argument('--ca-file', help='Trusted CA bundle when Python cannot use the system certificate chain.')
    operation = parser.add_mutually_exclusive_group()
    operation.add_argument('--refresh', action='store_true', help='Renew the current channel and older upgrade offers near expiry.')
    operation.add_argument('--bridge', action='store_true', help='Add an alternate base build without advancing the channel.')
    operation.add_argument('--repair-bridge', action='store_true', help='Replace a reviewed older route with a signed bridge to the current build, retaining the old feed.')
    parser.add_argument('--within-days', type=int, default=3, choices=range(0, 7))
    parser.add_argument('--key', type=pathlib.Path, help='Local signing key for --refresh --apply.')
    args = parser.parse_args()
    if args.refresh:
        if args.release_directory or args.apply and not args.key:
            parser.error('Use --refresh without a release directory and supply --key for --apply.')
        refresh_channel(GitHub(credential(), args.ca_file), args.channel, args.within_days,
                        args.key.resolve() if args.key else None, args.apply)
        return
    if not args.release_directory or args.key:
        parser.error('Supply a release directory. --key is only for --refresh.')
    folder = args.release_directory.resolve()
    github = GitHub(credential(), args.ca_file)
    if args.bridge or args.repair_bridge:
        publish_bridge(github,args.channel,folder/'stable.json',folder/'release.zip',args.apply,repair=args.repair_bridge)
    else:
        publication(github,args.channel,folder/'stable.json',folder/'release.zip',args.apply)


if __name__ == '__main__':
    try:
        main()
    except (RuntimeError, OSError, subprocess.CalledProcessError) as error:
        raise SystemExit(str(error)) from None
