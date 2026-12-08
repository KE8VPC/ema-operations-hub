"""Offline policy tests for unattended publication; no credentials or network."""
import importlib.util
from pathlib import Path
import unittest
from unittest.mock import patch

spec = importlib.util.spec_from_file_location('pipeline', Path(__file__).with_name('github-release-pipeline.py'))
pipeline = importlib.util.module_from_spec(spec)
spec.loader.exec_module(pipeline)


class PipelineTests(unittest.TestCase):
    def test_trusted_context(self):
        env = dict(GITHUB_ACTIONS='true', GITHUB_REPOSITORY='KE8VPC/ema-operations-hub',
                   GITHUB_REF='refs/heads/main', GITHUB_EVENT_NAME='push', GITHUB_SHA='a' * 40)
        for event in ('push', 'schedule', 'workflow_dispatch'):
            pipeline.context({**env, 'GITHUB_EVENT_NAME': event})
        for field, value in [('GITHUB_ACTIONS', 'false'), ('GITHUB_REPOSITORY', 'fork/repo'),
                             ('GITHUB_REF', 'refs/heads/topic'), ('GITHUB_EVENT_NAME', 'pull_request'),
                             ('GITHUB_EVENT_NAME', 'pull_request_target'), ('GITHUB_SHA', 'HEAD')]:
            with self.subTest(field=field, value=value), self.assertRaises(RuntimeError):
                pipeline.context({**env, field: value})

    def changes(self, diff):
        with patch.object(pipeline, 'git', return_value=diff):
            return pipeline.runtime_changes('a' * 40, 'b' * 40)

    def test_code_changes(self):
        self.assertEqual(self.changes('M\tapp/Core/Example.php\nA\tpublic/assets/example.js'),
                         ['app/Core/Example.php', 'public/assets/example.js'])

    def test_no_release_for_docs_tools_identity(self):
        self.assertEqual(self.changes('M\tdocs/README.md\nM\ttools/dev/test.py\nM\tapp/release.json'), [])

    def test_manual_release_boundaries(self):
        for line in ['D\tapp/Core/Example.php', 'A\tdatabase/migrations/999_change.sql',
                     'M\tmodules/weather/migrations/001_change.sql', 'M\tapp/Updates/Service.php',
                     'M\tconfig/defaults.php', 'M\tapp/bootstrap.php',
                     'M\ttools/run-application-update.php', 'M\ttools/recover-application-update.php']:
            with self.subTest(line=line), self.assertRaises(RuntimeError):
                self.changes(line)

    def test_retired_modules_are_not_distributed(self):
        self.assertEqual(self.changes('D\tmodules/epcr/example.php\nM\tpublic/neris-actions-preview.html'), [])


if __name__ == '__main__':
    unittest.main()
