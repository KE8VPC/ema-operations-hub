"""Real ErrorHandler in isolated CLI and loopback HTTP processes; no agency config."""
from pathlib import Path
import base64
import socket
import subprocess
import tempfile
import time
import urllib.error
import urllib.request

root = Path(__file__).resolve().parents[2]
checks = 0


def check(value, label):
    global checks
    if not value:
        raise AssertionError(label)
    checks += 1


with tempfile.TemporaryDirectory(prefix='opshub-cli-errors-') as directory:
    stage = Path(directory)
    encoded = base64.b64encode(str(root).replace('\\', '/').encode()).decode()
    fixture = stage / 'router.php'
    fixture.write_text('''<?php
namespace App\\Core {
 final class Config {
  public static function get(string $key,mixed $default=null):mixed{return $key==='app.debug'?false:$default;}
  public static function installed():bool{return false;}
 }
 final class View {
  public static function render(string $view,array $data,string $layout):void{echo '<h1>'.htmlspecialchars($data['pageTitle']).'</h1><p>'.htmlspecialchars($data['message']).'</p>';}
 }
}
namespace {
 define('ROOT_PATH',__DIR__);
 require base64_decode(''' + repr(encoded) + ''').'/app/Core/HttpException.php';
 require base64_decode(''' + repr(encoded) + ''').'/app/Core/ErrorHandler.php';
 App\\Core\\ErrorHandler::register();
 $mode=PHP_SAPI==='cli'?($argv[1]??'failure'):trim(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),'/');
 if($mode==='success'){echo "ok\\n";return;}
 if($mode==='missing')throw new App\\Core\\HttpException(404,'Synthetic missing item');
 function fixtureFailure(string $argument):never{throw new RuntimeException('Synthetic private error detail');}
 fixtureFailure('SENSITIVE_ARGUMENT_MARKER');
}
''', encoding='utf-8')
    failed = subprocess.run(['php', str(fixture), 'failure'], capture_output=True, text=True)
    check(failed.returncode == 1, 'Unhandled CLI failure must exit 1')
    check(failed.stdout == '', 'CLI failure must not render HTML to stdout')
    check('OPSHUB command failed' in failed.stderr, 'CLI failure explains where to investigate')
    check('storage/logs/' in failed.stderr, 'CLI failure points to the application log')
    check('Synthetic private error detail' not in failed.stderr, 'Private error detail is not written to stderr')
    check('SENSITIVE_ARGUMENT_MARKER' not in failed.stderr, 'Arguments are not written to stderr')
    logs = list((stage / 'storage/logs').glob('app-*.log'))
    check(len(logs) == 1, 'A private application log was created')
    log = logs[0].read_text()
    check('Synthetic private error detail' in log, 'Private log retains diagnostic detail')
    check('fixtureFailure()' in log and 'SENSITIVE_ARGUMENT_MARKER' not in log, 'Trace retains function names but excludes arguments')
    successful = subprocess.run(['php', str(fixture), 'success'], capture_output=True, text=True)
    check(successful.returncode == 0 and successful.stdout == 'ok\n' and not successful.stderr, 'Successful CLI behavior is unchanged')
    with socket.socket() as probe:
        probe.bind(('127.0.0.1', 0))
        port = probe.getsockname()[1]
    server = subprocess.Popen(['php', '-S', f'127.0.0.1:{port}', str(fixture)], cwd=stage,
                              stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
    client = urllib.request.build_opener(urllib.request.ProxyHandler({}))
    try:
        for attempt in range(100):
            try:
                with client.open(f'http://127.0.0.1:{port}/success', timeout=1) as response:
                    check(response.status == 200 and response.read() == b'ok\n', 'Successful HTTP request is unchanged')
                break
            except urllib.error.URLError:
                if server.poll() is not None:
                    raise RuntimeError('Local PHP fixture server exited')
                time.sleep(.05)
        else:
            raise RuntimeError('Local PHP fixture server was not ready')
        for mode, expected, text in [('failure', 500, 'An unexpected error occurred.'),
                                     ('missing', 404, 'Synthetic missing item')]:
            try:
                client.open(f'http://127.0.0.1:{port}/{mode}', timeout=5)
                raise AssertionError('Expected HTTP error status')
            except urllib.error.HTTPError as error:
                body = error.read().decode()
                check(error.code == expected, 'Web error status is preserved')
                check('<h1>' in body and text in body, 'Web error page is preserved')
                check('Synthetic private error detail' not in body and 'OPSHUB command failed' not in body,
                      'CLI output and private details do not leak into the web response')
    finally:
        server.terminate()
        server.wait(timeout=10)
print(f'{checks} isolated CLI/HTTP error-reporting checks passed. No hosting, operational data or provider requests.')
