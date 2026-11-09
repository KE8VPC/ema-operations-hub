"""GitHub-hosted SSH deployment entry point. No credential is stored in the checkout."""
import argparse, json, os, pathlib, re, subprocess, sys, tempfile
import deploy

REPOSITORY = 'KE8VPC/ema-operations-hub'
REF = 'refs/heads/main'
SECRET = 'DREAMHOST_SSH_KEY'
TESTS = [
    'test-module-navigation-isolation.php', 'test-primary-navigation.php',
    'test-settings-directory.php', 'test-installation-local-users.php', 'test-about-maintenance.php',
    'test-single-agency-role-save.php', 'test-single-agency-architecture.php',
    'test-single-agency-audit-boundaries.php', 'test-single-agency-polling-scope.php',
    'test-single-agency-scheduler.php',
]


def check_context(env, applying):
    if env.get('GITHUB_ACTIONS') != 'true' or env.get('GITHUB_REPOSITORY') != REPOSITORY or env.get('GITHUB_REF') != REF:
        raise RuntimeError('Deployment is restricted to this repository and main branch in GitHub Actions')
    if env.get('GITHUB_EVENT_NAME') not in {'push', 'workflow_dispatch'}:
        raise RuntimeError('This event cannot deploy')
    if not re.fullmatch('[a-f0-9]{40}', env.get('GITHUB_SHA', '')):
        raise RuntimeError('Missing exact source commit')
    if applying:
        if env['GITHUB_EVENT_NAME'] == 'push' and env.get('OPSHUB_DREAMHOST_AUTO_DEPLOY') != 'true':
            raise RuntimeError('Automatic publication has not been enabled')
        if env['GITHUB_EVENT_NAME'] == 'workflow_dispatch' and env.get('OPSHUB_MANUAL_DEPLOY_APPROVAL') != 'DEPLOY OPSHUB':
            raise RuntimeError('Manual deployment requires the DEPLOY OPSHUB approval input')


def check_checkout(root, env):
    head = subprocess.check_output(['git','-C',str(root),'rev-parse','HEAD'],text=True).strip()
    if head != env['GITHUB_SHA']:
        raise RuntimeError('Checkout does not match the triggering commit')
    latest = subprocess.check_output(['git','-C',str(root),'ls-remote','origin',REF],text=True).split()
    if not latest or latest[0] != head:
        raise RuntimeError('A newer main push exists; this stale run will not publish')


def validate_source(root):
    names = subprocess.check_output(['git','-C',str(root),'ls-files'],text=True).splitlines()
    checked = 0
    for name in names:
        path = root / name
        if deploy.allowed(name) and name.endswith('.php'):
            if path.is_symlink() or not path.is_file():
                raise RuntimeError('Missing deployable source or symlink: ' + name)
            result = subprocess.run(['php','-l'],input=path.read_bytes(),stdout=subprocess.PIPE,stderr=subprocess.STDOUT)
            if result.returncode:
                raise RuntimeError('PHP syntax failed: ' + name + '\n' + result.stdout.decode(errors='replace'))
            checked += 1
    for test in TESTS:
        # setup-php loads mbstring and pdo_sqlite; do not load duplicate extensions.
        subprocess.run(['php',str(root/'tools/dev'/test)],check=True)
    for test in ['test_deploy.py','test_automation.py','test_github_actions.py']:
        subprocess.run([sys.executable,str(root/'tools/windows-deploy'/test)],check=True)
    print(f'Validated {checked} deployable PHP files and focused source/deployment regressions.')


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--validate', action='store_true', help='Local checks only, without deployment credentials')
    args = parser.parse_args()
    mode = os.environ.get('OPSHUB_DEPLOY_MODE','preview')
    if mode not in {'preview','deploy'}:
        raise RuntimeError('Choose preview or deploy')
    applying = mode == 'deploy'
    check_context(os.environ, applying)
    root = deploy.ROOT
    check_checkout(root, os.environ)
    if args.validate:
        validate_source(root)
        return
    key_value = os.environ.get(SECRET, '').strip()
    if not key_value:
        raise RuntimeError('Add the ' + SECRET + ' repository secret before testing SSH')
    if 'PRIVATE KEY-----' not in key_value or not key_value.startswith('-----BEGIN '):
        raise RuntimeError(SECRET + ' must contain the complete private SSH key, not its public key or filename')
    with tempfile.TemporaryDirectory(prefix='opshub-actions-', dir=os.environ.get('RUNNER_TEMP')) as directory:
        directory = pathlib.Path(directory).resolve()
        if directory.is_relative_to(root.resolve()):
            raise RuntimeError('The credential temporary directory must be outside the source checkout')
        key = directory/'identity'
        key.write_text(key_value.replace('\r\n','\n')+'\n')
        key.chmod(0o600)
        result = subprocess.run(['ssh-keygen','-y','-P','','-f',str(key)],stdout=subprocess.DEVNULL,stderr=subprocess.PIPE)
        if result.returncode:
            raise RuntimeError('Deployment key is invalid or requires a passphrase; GitHub needs a dedicated unattended key')
        policy = directory/'approval.json'
        policy.write_text(json.dumps({'enabled': True, 'approval':'ENABLE OPSHUB PUSH TO LIVE', 'branch':'main', 'target':deploy.HOST+':'+deploy.TARGET,'health_url':'https://www.auglaize.co/hub/login'}))
        policy.chmod(0o600)
        saved = sys.argv
        try:
            sys.argv = ['deploy.py','--ssh-key',str(key),'--schema-check']
            if applying:
                sys.argv += ['--apply','--automation-policy',str(policy)]
            deploy.main()
        finally:
            sys.argv = saved


if __name__ == '__main__':
    try:
        main()
    except Exception as error:
        print('STOPPED: '+str(error),file=sys.stderr)
        sys.exit(1)
