"""One polling cycle for an explicitly activated, isolated Windows deployment checkout.
Run every minute with Task Scheduler after reviewing the documented activation procedure.
Never run against a developer's working directory. No hosted Actions minutes required.
"""
import argparse, datetime, json, os, pathlib, re, subprocess, sys
import deploy

ORIGIN = 'git@github.com:KE8VPC/ema-operations-hub.git'


def command(root, *args):
    return subprocess.check_output(['git', '-C', str(root), *args], text=True).strip()


def validate_delta(names):
    for name in names:
        if name.endswith('.sql') or '/migrations/' in name or name.startswith(('app/Updates/', 'tools/windows-deploy/')) or name.endswith(('/module.json','/plugin.json')):
            raise RuntimeError('Manual release review required: ' + name)


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--policy', type=pathlib.Path, required=True)
    parser.add_argument('--checkout', type=pathlib.Path, required=True)
    args = parser.parse_args()
    root = args.checkout.resolve()
    policy_path = args.policy.resolve()
    policy = json.loads(policy_path.read_text())
    if policy_path.is_relative_to(root) or policy.get('enabled') is not True or policy.get('approval') != 'ENABLE OPSHUB PUSH TO LIVE':
        raise RuntimeError('Automation is inactive; explicit activation required outside checkout')
    if policy.get('branch') != 'main' or policy.get('target') != deploy.HOST + ':' + deploy.TARGET or policy.get('health_url') != 'https://auglaize.co/hub/login':
        raise RuntimeError('Unexpected deployment branch or target')
    if root == deploy.ROOT or command(root, 'remote', 'get-url', 'origin') != ORIGIN:
        raise RuntimeError('Use a dedicated clone with the verified repository origin')
    if command(root, 'status', '--porcelain'):
        raise RuntimeError('Deployment checkout must be clean')
    state_path = policy_path.with_suffix('.state.json')
    lock_path = policy_path.with_suffix('.lock')
    fd = os.open(lock_path, os.O_CREAT | os.O_EXCL | os.O_WRONLY, 0o600)
    state = {}
    try:
        if state_path.exists():
            state = json.loads(state_path.read_text())
        baseline = state.get('deployed_commit', policy.get('accepted_live_commit', ''))
        if not re.fullmatch('[a-f0-9]{40}', baseline):
            raise RuntimeError('Record the verified current live commit before activation')
        command(root, 'fetch', '--no-tags', 'origin', 'main')
        candidate = command(root, 'rev-parse', 'refs/remotes/origin/main')
        if candidate == baseline:
            print('No new push.'); return
        if state.get('failed_commit'):
            raise RuntimeError('Previous run failed; review private state and recover before resuming')
        subprocess.run(['git','-C',str(root),'merge-base','--is-ancestor',baseline,candidate], check=True)
        names = command(root, 'diff', '--name-only', baseline, candidate).splitlines()
        validate_delta(names)
        if command(root, 'diff', '--name-only', '--diff-filter=D', baseline, candidate):
            raise RuntimeError('Tracked file deletions require manual release review')
        command(root, 'checkout', '--detach', candidate)
        # Lint all deployable PHP, not just changed files.
        for name in command(root, 'ls-files').splitlines():
            if deploy.allowed(name) and name.endswith('.php'):
                subprocess.run(['php','-l',str(root / name)],check=True,stdout=subprocess.DEVNULL)
        for test in ['test-module-navigation-isolation.php','test-single-agency-role-save.php','test-single-agency-architecture.php','test-single-agency-audit-boundaries.php','test-installation-local-users.php','test-primary-navigation.php','test-settings-directory.php']:
            subprocess.run(['php','-d','extension=pdo_sqlite','-d','extension=mbstring',str(root/'tools/dev'/test)],check=True)
        deploy.ROOT = root
        saved = sys.argv
        try:
            sys.argv = ['deploy.py','--apply','--automation-policy',str(policy_path)]
            deploy.main()
        finally:
            sys.argv = saved
        state.update(deployed_commit=candidate, status='complete', timestamp=datetime.datetime.now(datetime.timezone.utc).isoformat())
    except Exception as error:
        state.update(status='blocked', failed_commit=locals().get('candidate','unknown'), error=str(error), timestamp=datetime.datetime.now(datetime.timezone.utc).isoformat())
        raise
    finally:
        temp = state_path.with_suffix('.tmp')
        temp.write_text(json.dumps(state, indent=2))
        os.replace(temp, state_path)
        os.close(fd)
        lock_path.unlink()


if __name__ == '__main__':
    main()
