"""Build and publish signed code updates on GitHub; never connect to customer sites."""
import argparse
import datetime
import importlib.util
import json
import os
from pathlib import Path
import re
import subprocess
import tempfile
import urllib.request
import zipfile

ROOT = Path(__file__).resolve().parents[2]
spec = importlib.util.spec_from_file_location('publisher', ROOT / 'tools/dev/publish-github-release.py')
publisher = importlib.util.module_from_spec(spec)
spec.loader.exec_module(publisher)


def git(*args):
    return subprocess.check_output(['git', *args], cwd=ROOT, text=True).strip()


def context(env):
    if (env.get('GITHUB_ACTIONS') != 'true' or
            env.get('GITHUB_REPOSITORY') != 'KE8VPC/ema-operations-hub' or
            env.get('GITHUB_REF') != 'refs/heads/main' or
            env.get('GITHUB_EVENT_NAME') not in ('push', 'schedule', 'workflow_dispatch') or
            not re.fullmatch('[a-f0-9]{40}', env.get('GITHUB_SHA', ''))):
        raise RuntimeError('Publishing requires this repository, main, and a trusted Actions event.')


def runtime_changes(base, target):
    changes = []
    for line in git('diff', '--no-renames', '--name-status', base, target).splitlines():
        status, name = line.split('\t')
        if name == 'app/release.json' or name.lower().endswith('.md'):
            continue
        if name.startswith(('modules/epcr/', 'modules/developer-example/')) or name == 'public/neris-actions-preview.html':
            continue
        if not (name.startswith(('app/', 'config/', 'modules/', 'plugins/', 'public/', 'themes/', 'database/migrations/')) or
                name in ('index.php', 'robots.txt', 'site.webmanifest', 'tools/run-application-update.php', 'tools/recover-application-update.php')):
            continue
        if status == 'D' or name.endswith('.sql') or name.startswith(('app/Updates/', 'config/')) or name in ('app/bootstrap.php', 'tools/run-application-update.php', 'tools/recover-application-update.php'):
            raise RuntimeError('Separately reviewed release required for: ' + name)
        changes.append(name)
    return changes


def current_package(github, channel, folder):
    release = github.release(channel)
    if not release or release['draft']:
        raise RuntimeError('An existing published channel is required.')
    asset = github.assets(release)['latest.json']
    offer = publisher.read_offer(github, channel, 'latest.json', asset, folder)
    tag = publisher.package_tag(offer)
    package = github.release(tag)
    if not package or package['draft']:
        raise RuntimeError('Current package is not published.')
    publisher.require_digest(github.assets(package).get('release.zip'), offer['package_sha256'])
    request = urllib.request.Request(offer['package_url'], headers={'User-Agent': 'OPSHUB-Release-Pipeline'})
    with github.public.open(request, timeout=120) as response:
        data = response.read(110 * 1024 * 1024 + 1)
    archive = folder / 'release.zip'
    archive.write_bytes(data)
    publisher.verify_feed(folder / 'latest.json', archive)
    with zipfile.ZipFile(archive) as z:
        manifest = json.loads(z.read('manifest.json'))
    if not re.fullmatch('[a-f0-9]{40}', manifest.get('source_commit', '')):
        raise RuntimeError('Current signed package has no exact source commit.')
    return offer, manifest


def run(mode, force=False):
    context(os.environ)
    target = git('rev-parse', 'HEAD')
    if target != os.environ['GITHUB_SHA'] or git('ls-remote', 'origin', 'refs/heads/main').split()[0] != target:
        raise RuntimeError('A newer main commit exists or checkout differs from the trigger.')
    secret = os.environ.pop('OPSHUB_RELEASE_SIGNING_KEY', '').strip()
    if not secret:
        raise RuntimeError('Configure the OPSHUB_RELEASE_SIGNING_KEY Actions secret.')
    github = publisher.GitHub(publisher.credential(), None)
    with tempfile.TemporaryDirectory(prefix='opshub-release-', dir=os.environ.get('RUNNER_TEMP')) as tmp:
        directory = Path(tmp).resolve()
        if directory.is_relative_to(ROOT):
            raise RuntimeError('Private signing material must stay outside the checkout.')
        key = directory / 'signing.key'
        key.write_text(secret)
        key.chmod(0o600)
        del secret
        # Run both channels even when one fails, and never publish a new release on renewal failure.
        errors = []
        for channel in ('stable', 'preview'):
            try:
                publisher.refresh_channel(github, channel, 3, key, True)
            except Exception as error:
                errors.append(channel + ': ' + str(error))
        if errors:
            raise RuntimeError('; '.join(errors))
        if mode == 'renew':
            return
        for name in ('stable', 'preview'):
            (directory / name).mkdir()
        stable, manifest = current_package(github, 'stable', directory / 'stable')
        preview, preview_manifest = current_package(github, 'preview', directory / 'preview')
        if not publisher.same_package(stable, preview):
            # Resume a run that published Preview but failed before Stable promotion.
            if preview['base_build'] != stable['build'] or preview_manifest['source_commit'] != target:
                raise RuntimeError('Preview and Stable diverged; review before advancing either channel.')
            runtime_changes(manifest['source_commit'], target)
            publisher.publication(github, 'stable', directory / 'preview/latest.json', directory / 'preview/release.zip', True)
            print('Resumed Stable promotion of the verified Preview package.')
            return
        base = manifest['source_commit']
        subprocess.run(['git', 'merge-base', '--is-ancestor', base, target], cwd=ROOT, check=True)
        changed = runtime_changes(base, target)
        if not changed and not force:
            print('No distributable application changes; feeds renewed, no new build needed.')
            return
        version = re.search(r"APP_VERSION\s*=\s*'([^']+)'", git('show', target + ':app/Core/Migrations.php')).group(1)
        if version != stable['version']:
            raise RuntimeError('Application version changes require a separately reviewed release.')
        build = max(int(datetime.datetime.now(datetime.timezone.utc).strftime('%Y%m%d%H%M%S')), stable['build'] + 1)
        output = directory / 'candidate'
        baseline = directory / 'baseline.json'
        baseline.write_text(json.dumps(manifest))
        command = ['php', 'tools/dev/publish-application-release.php', '--key=' + str(key),
                   '--base-ref=' + base, '--target-ref=' + target, '--base-build=' + str(stable['build']),
                   '--base-version=' + stable['version'], '--version=' + version, '--build=' + str(build),
                   '--baseline-manifest=' + str(baseline), '--output=' + str(output),
                   '--package-url=' + publisher.ASSETS + f'build-{build}/release.zip',
                   '--notes=Automatic tested release from ' + target]
        subprocess.run(command, cwd=ROOT, check=True)
        for channel in ('preview', 'stable'):
            publisher.publication(github, channel, output / 'stable.json', output / 'release.zip', True)
        print(f'Published build {build} from {target}; {len(changed)} application changes. Sites use their own updater.')


if __name__ == '__main__':
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--mode', choices=('publish', 'renew'), required=True)
    parser.add_argument('--force', action='store_true', help='Publish a signed identity-only release for end-to-end acceptance.')
    args = parser.parse_args()
    run(args.mode, args.force)
