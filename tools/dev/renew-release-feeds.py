"""Renew existing signed feeds on the trusted Windows publisher workstation."""
import argparse
import datetime
import json
import os
from pathlib import Path
import subprocess
import sys
import tempfile


def renew(config, runner=subprocess.run):
    root = Path(__file__).resolve().parents[2]
    key = Path(config['key']).resolve()
    if key.is_relative_to(root) or not key.is_file():
        raise RuntimeError('Signing key must exist outside the checkout.')
    results = []
    for channel in ('stable', 'preview'):
        command = [sys.executable, '-u', str(root/'tools/dev/publish-github-release.py'),
                   '--channel', channel, '--refresh', '--within-days', '3',
                   '--key', str(key), '--apply']
        if config.get('ca_file'):
            command += ['--ca-file', config['ca_file']]
        try:
            result = runner(command, cwd=root, capture_output=True, text=True,
                            timeout=1800, env={**os.environ, 'GIT_TERMINAL_PROMPT': '0', 'GCM_INTERACTIVE': 'Never'})
            results.append({'channel': channel, 'success': result.returncode == 0,
                            'output': result.stdout[-20000:], 'error': result.stderr[-4000:]})
        except subprocess.TimeoutExpired:
            results.append({'channel': channel, 'success': False, 'error': 'Publisher timed out; inspect channel before retrying.'})
    return results


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--config', required=True, type=Path)
    args = parser.parse_args()
    config_path = args.config.resolve()
    root = Path(__file__).resolve().parents[2]
    if config_path.is_relative_to(root):
        raise RuntimeError('Publisher configuration must remain outside the checkout.')
    config = json.loads(config_path.read_text())
    # Windows byte lock prevents overlapping task/manual invocations.
    import msvcrt
    with open(config_path.with_suffix('.lock'), 'a+b') as lock:
        lock.seek(0); lock.write(b'0'); lock.flush(); lock.seek(0)
        msvcrt.locking(lock.fileno(), msvcrt.LK_NBLCK, 1)
        results = renew(config)
        receipt = {'checked_at': datetime.datetime.now(datetime.timezone.utc).isoformat(), 'results': results}
        destination = config_path.with_suffix('.status.json')
        with tempfile.NamedTemporaryFile('w', dir=destination.parent, delete=False, encoding='utf-8') as output:
            json.dump(receipt, output, indent=2); temporary = output.name
        os.replace(temporary, destination)
        if not all(result['success'] for result in results):
            raise RuntimeError('Feed renewal failed; inspect private publisher status receipt.')
        print('Stable and Preview feeds verified; private status receipt saved.')


if __name__ == '__main__':
    main()
