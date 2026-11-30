"""Offline release publication checks against an in-memory GitHub fixture."""
import hashlib
import importlib.util
import json
from pathlib import Path
import tempfile
import unittest
from unittest.mock import patch


spec = importlib.util.spec_from_file_location('publisher', Path(__file__).with_name('publish-github-release.py'))
publisher = importlib.util.module_from_spec(spec)
spec.loader.exec_module(publisher)


class GithubFixture:
    def __init__(self):
        self.releases = {}
        self.changes = []
        self.latest = None

    def request(self, path, body=None, method='GET', missing=False):
        if path == '/releases/latest' and method == 'GET':
            return self.releases.get(self.latest)
        if method == 'PATCH':
            assert body == {'prerelease': False, 'make_latest': 'true'}
            release = next(r for r in self.releases.values() if path == '/releases/'+str(r['id']))
            release['prerelease'] = False
            self.latest = release['tag']
            self.changes.append(('stable-label', release['tag']))
            return release
        assert path == ''
        return {'private': False, 'full_name': publisher.REPO}

    def release(self, tag):
        return self.releases.get(tag)

    def assets(self, release):
        return dict(release['assets'])

    def public_asset(self, tag, name):
        return self.releases[tag]['assets'][name]['data']

    def create(self, tag, name, notes, draft, prerelease):
        assert tag not in self.releases
        release = {'id':len(self.releases)+1, 'tag': tag, 'tag_name': tag, 'draft': draft, 'prerelease':prerelease, 'assets': {}}
        self.releases[tag] = release
        self.changes.append(('create', tag))
        return release

    def upload(self, release, name, data, content_type):
        assert name not in release['assets']
        asset = {'id': object(), 'release': release, 'name': name, 'data': data, 'state': 'uploaded',
                 'digest': 'sha256:' + hashlib.sha256(data).hexdigest()}
        release['assets'][name] = asset
        self.changes.append(('upload', name))
        return asset

    def publish(self, release):
        release['draft'] = False

    def rename(self, asset, name):
        release = asset['release']
        assert name not in release['assets']
        del release['assets'][asset['name']]
        release['assets'][name] = asset
        asset['name'] = name
        self.changes.append(('rename', name))
        return asset


class PublicationTests(unittest.TestCase):
    def test_public_feed_read_is_fresh_and_unauthenticated(self):
        import io
        from unittest.mock import Mock
        client = object.__new__(publisher.GitHub)
        client.public = Mock()
        client.public.open.side_effect = [io.BytesIO(b'first'), io.BytesIO(b'second')]
        with patch.object(publisher.time, 'time_ns', side_effect=[111, 222]):
            self.assertEqual(client.public_asset('preview', 'latest.json'), b'first')
            self.assertEqual(client.public_asset('preview', 'latest.json'), b'second')
        requests = [call.args[0] for call in client.public.open.call_args_list]
        self.assertNotEqual(requests[0].full_url, requests[1].full_url)
        self.assertTrue(all(r.full_url.startswith(publisher.ASSETS+'preview/latest.json?') for r in requests))
        self.assertTrue(all(r.get_header('Authorization') is None for r in requests))
        self.assertTrue(all(r.get_header('Cache-control') == 'no-cache' for r in requests))

    def test_stale_or_tampered_offer_still_fails_digest(self):
        self.candidate(10, 11)
        self.publish()
        asset = self.github.assets(self.github.release('preview'))['latest.json']
        with patch.object(self.github, 'public_asset', return_value=b'old or tampered'):
            with self.assertRaisesRegex(RuntimeError, 'unexpected digest'):
                publisher.read_offer(self.github, 'preview', 'latest.json', asset)

    def setUp(self):
        self.workspace = tempfile.TemporaryDirectory()
        self.addCleanup(self.workspace.cleanup)
        self.feed = Path(self.workspace.name) / 'stable.json'
        self.zip = Path(self.workspace.name) / 'release.zip'
        self.github = GithubFixture()
        verify = patch.object(publisher, 'verify_feed', side_effect=lambda path, archive=None: json.loads(path.read_bytes()))
        verify.start()
        self.addCleanup(verify.stop)

    def candidate(self, base, build, expires=600, bridge=False):
        archive = f'fixture ZIP {base}-{build}'.encode()
        tag = f'build-{build}' + (f'-from-{base}' if bridge else '')
        self.zip.write_bytes(archive)
        self.feed.write_text(json.dumps({'base_build': base, 'build': build, 'sequence': build,
                                        'version': '1.3.57', 'expires': expires, 'manifest_sha256': str(build),
                                        'package_sha256': hashlib.sha256(archive).hexdigest(),
                                        'package_url': publisher.ASSETS + f'{tag}/release.zip'}))

    def publish(self, channel='preview', apply=True):
        publisher.publication(self.github, channel, self.feed, self.zip, apply)

    def test_read_only_and_idempotent_preview(self):
        self.candidate(10, 11)
        self.publish(apply=False)
        self.assertFalse(self.github.changes)
        self.publish()
        changes = list(self.github.changes)
        self.publish()
        self.assertEqual(changes, self.github.changes)

    def test_preserves_previous_upgrade_hop(self):
        self.candidate(10, 11)
        self.publish()
        old_bytes = self.github.public_asset('preview', 'latest.json')
        self.candidate(11, 12)
        self.publish()
        self.assertEqual(old_bytes, self.github.public_asset('preview', 'from-10.json'))
        self.assertEqual(self.feed.read_bytes(), self.github.public_asset('preview', 'latest.json'))

    def test_requires_continuous_builds(self):
        self.candidate(10, 11)
        self.publish()
        changes = list(self.github.changes)
        self.candidate(12, 13)
        with self.assertRaisesRegex(RuntimeError, 'current channel build'):
            self.publish()
        self.assertEqual(changes, self.github.changes)

    def test_stable_promotion_reuses_preview_package(self):
        self.candidate(10, 11)
        with self.assertRaisesRegex(RuntimeError, 'published on Preview'):
            self.publish('stable')
        self.publish()
        self.publish('stable')
        self.assertEqual(self.github.public_asset('preview', 'latest.json'),
                         self.github.public_asset('stable', 'latest.json'))
        self.assertEqual([('upload', 'release.zip')], [x for x in self.github.changes if x[1] == 'release.zip'])
        self.assertFalse(self.github.release('build-11')['prerelease'])

    def test_stable_label_repair_is_read_only_until_apply_and_idempotent(self):
        self.candidate(10, 11)
        self.publish()
        self.publish('stable')
        release = self.github.release('build-11')
        release['prerelease'] = True  # Historical publisher left this label unchanged.
        changes = list(self.github.changes)
        feed = self.github.public_asset('stable', 'latest.json')
        self.publish('stable', apply=False)
        self.assertEqual(changes, self.github.changes)
        self.publish('stable')
        self.assertFalse(release['prerelease'])
        self.assertEqual(feed, self.github.public_asset('stable', 'latest.json'))
        self.assertEqual([('stable-label','build-11')], self.github.changes[len(changes):])
        changes = list(self.github.changes)
        self.publish('stable')
        self.publish('preview')
        self.assertEqual(changes, self.github.changes)
        self.assertFalse(release['prerelease'])

    def test_failed_public_verification_does_not_promote_label(self):
        self.candidate(10, 11)
        self.publish()
        with patch.object(publisher,'verify_public_feed',side_effect=RuntimeError('public check failed')):
            with self.assertRaisesRegex(RuntimeError,'public check failed'):
                self.publish('stable')
        self.assertTrue(self.github.release('build-11')['prerelease'])
        self.publish('stable')
        self.assertFalse(self.github.release('build-11')['prerelease'])

    def test_label_failure_preserves_feed_and_retries_without_reupload(self):
        self.candidate(10, 11)
        self.publish()
        request = self.github.request
        def fail_label(path, body=None, method='GET', missing=False):
            if method == 'PATCH':
                raise RuntimeError('Simulated label API failure')
            return request(path, body, method, missing=missing)
        with patch.object(self.github,'request',side_effect=fail_label):
            with self.assertRaisesRegex(RuntimeError,'label API failure'):
                self.publish('stable')
        assets = self.github.assets(self.github.release('stable'))
        self.assertEqual(self.feed.read_bytes(), self.github.public_asset('stable','latest.json'))
        self.publish('stable')
        self.assertEqual(assets, self.github.assets(self.github.release('stable')))
        self.assertEqual(1, self.github.changes.count(('upload','release.zip')))
        self.assertFalse(self.github.release('build-11')['prerelease'])

    def test_older_candidate_cannot_change_latest_stable_label(self):
        self.candidate(10, 11)
        self.publish()
        self.publish('stable')
        self.candidate(11, 12)
        self.publish()
        self.publish('stable')
        self.candidate(10, 11)
        changes = list(self.github.changes)
        with self.assertRaisesRegex(RuntimeError,'current channel build'):
            self.publish('stable')
        self.assertEqual(changes,self.github.changes)

    def test_refresh_keeps_archive(self):
        self.candidate(10, 11)
        self.publish()
        self.candidate(10, 11, expires=900)
        self.publish()
        latest = json.loads(self.github.public_asset('preview', 'latest.json'))
        self.assertEqual(latest['expires'], 900)
        self.assertEqual([('upload', 'release.zip')], [x for x in self.github.changes if x[1] == 'release.zip'])

    def test_failed_swap_restores_live_feed_and_retry_reuses_staged_asset(self):
        self.candidate(10, 11)
        self.publish()
        original = self.github.public_asset('preview', 'latest.json')
        self.candidate(11, 12)
        rename = self.github.rename

        def interrupt(asset, name):
            if name == 'latest.json' and asset['name'].startswith('candidate-'):
                raise RuntimeError('Simulated interrupted promotion.')
            return rename(asset, name)

        with patch.object(self.github, 'rename', side_effect=interrupt):
            with self.assertRaisesRegex(RuntimeError, 'interrupted promotion'):
                self.publish()
        self.assertEqual(original, self.github.public_asset('preview', 'latest.json'))
        self.publish()
        self.assertEqual(original, self.github.public_asset('preview', 'from-10.json'))
        self.assertEqual(self.feed.read_bytes(), self.github.public_asset('preview', 'latest.json'))

    def test_renewal_preserves_latest_and_older_hops(self):
        self.candidate(10, 11)
        self.publish()
        self.candidate(11, 12, expires=700)
        self.publish()
        changes = list(self.github.changes)
        with patch.object(publisher.time, 'time', return_value=1000):
            publisher.refresh_channel(self.github, 'preview', 0, None, False)
            self.assertEqual(changes, self.github.changes)
            with patch.object(publisher, 'refresh_feed', side_effect=self.renew):
                publisher.refresh_channel(self.github, 'preview', 0, 'fixture-key', True)
        for name, build in [('from-10.json', 11), ('latest.json', 12)]:
            offer = json.loads(self.github.public_asset('preview', name))
            self.assertEqual(offer['build'], build)
            self.assertEqual(offer['expires'], 2000)
        self.assertEqual(2, sum(change == ('upload', 'release.zip') for change in self.github.changes))

    def test_renewal_verifies_every_candidate_before_publishing(self):
        self.candidate(10, 11)
        self.publish()
        self.candidate(11, 12)
        self.publish()
        changes = list(self.github.changes)

        def bad_second(path, key, output):
            renewed = self.renew(path, key, output)
            if path.name == 'latest.json':
                data = json.loads(renewed.read_bytes())
                data['sequence'] += 1
                renewed.write_text(json.dumps(data))
            return renewed

        with patch.object(publisher.time, 'time', return_value=1000), patch.object(publisher, 'refresh_feed', side_effect=bad_second):
            with self.assertRaisesRegex(RuntimeError, 'changes unrelated fields'):
                publisher.refresh_channel(self.github, 'preview', 0, 'fixture-key', True)
        self.assertEqual(changes, self.github.changes)

    def test_public_feed_verification_retries_cached_bytes(self):
        with patch.object(self.github, 'public_asset', side_effect=[b'older', b'current']) as download, \
                patch.object(publisher.time, 'sleep') as wait:
            publisher.verify_public_feed(self.github, 'preview', 'latest.json', b'current')
        self.assertEqual(download.call_count, 2)
        wait.assert_called_once_with(2)

    def test_bridge_adds_clean_install_path_without_advancing_latest(self):
        self.candidate(10, 13)
        self.publish()
        latest = self.github.public_asset('preview', 'latest.json')
        self.candidate(12, 13, bridge=True)
        publisher.publish_bridge(self.github, 'preview', self.feed, self.zip, True)
        self.assertEqual(latest, self.github.public_asset('preview', 'latest.json'))
        self.assertEqual(self.feed.read_bytes(), self.github.public_asset('preview', 'from-12.json'))
        changes = list(self.github.changes)
        publisher.publish_bridge(self.github, 'preview', self.feed, self.zip, True)
        self.assertEqual(changes, self.github.changes)
        with patch.object(publisher.time, 'time', return_value=1000), patch.object(publisher, 'refresh_feed', side_effect=self.renew):
            publisher.refresh_channel(self.github, 'preview', 0, 'fixture-key', True)
        self.assertEqual(2000, json.loads(self.github.public_asset('preview', 'from-12.json'))['expires'])

    def test_repaired_bridge_preserves_older_route_and_latest(self):
        self.candidate(10,11);self.publish();self.publish('stable')
        old=self.github.public_asset('preview','latest.json')
        self.candidate(11,12);self.publish();self.publish('stable')
        latest=self.github.public_asset('preview','latest.json')
        self.candidate(10,12,bridge=True)
        with self.assertRaisesRegex(RuntimeError,'different upgrade route'):
            publisher.publish_bridge(self.github,'preview',self.feed,self.zip,True)
        changes=list(self.github.changes)
        publisher.publish_bridge(self.github,'preview',self.feed,self.zip,False,repair=True)
        self.assertEqual(changes,self.github.changes)
        publisher.publish_bridge(self.github,'preview',self.feed,self.zip,True,repair=True)
        self.assertEqual(old,self.github.public_asset('preview','superseded-from-10-to-11.json'))
        self.assertEqual(latest,self.github.public_asset('preview','latest.json'))
        self.assertEqual(self.feed.read_bytes(),self.github.public_asset('preview','from-10.json'))
        publisher.publish_bridge(self.github,'stable',self.feed,self.zip,True,repair=True)
        self.assertEqual(old,self.github.public_asset('stable','superseded-from-10-to-11.json'))
        changes=list(self.github.changes)
        publisher.publish_bridge(self.github,'stable',self.feed,self.zip,True,repair=True)
        self.assertEqual(changes,self.github.changes)

    def test_repair_requires_existing_older_route(self):
        self.candidate(10,13);self.publish()
        self.candidate(12,13,bridge=True)
        changes=list(self.github.changes)
        with self.assertRaisesRegex(RuntimeError,'existing older signed route'):
            publisher.publish_bridge(self.github,'preview',self.feed,self.zip,True,repair=True)
        self.assertEqual(changes,self.github.changes)

    def test_bridge_rejects_wrong_target_and_existing_main_base(self):
        self.candidate(10, 13)
        self.publish()
        changes = list(self.github.changes)
        self.candidate(12, 14, bridge=True)
        with self.assertRaisesRegex(RuntimeError, 'current channel build'):
            publisher.publish_bridge(self.github, 'preview', self.feed, self.zip, True)
        self.candidate(10, 13, bridge=True)
        with self.assertRaisesRegex(RuntimeError, 'already serves'):
            publisher.publish_bridge(self.github, 'preview', self.feed, self.zip, True)
        self.assertEqual(changes, self.github.changes)

    @staticmethod
    def renew(path, key, output):
        updated = json.loads(path.read_bytes())
        updated['expires'] = 2000
        output.mkdir()
        feed = output / 'stable.json'
        feed.write_text(json.dumps(updated))
        return feed


if __name__ == '__main__':
    unittest.main()
