<?php
declare(strict_types=1);
// Never run against application configuration or a hosted database.
if(PHP_SAPI!=='cli-server'||getenv('OPSHUB_PASSKEY_FIXTURE')!=='1'||!hash_equals((string)getenv('OPSHUB_PASSKEY_FIXTURE_NONCE'),(string)($_SERVER['HTTP_X_OPSHUB_FIXTURE']??''))){http_response_code(403);exit;}
require __DIR__.'/passkey-test-bootstrap.php';
$base=realpath(ROOT_PATH.'/outputs/passkey-checks');$path=(string)getenv('OPSHUB_PASSKEY_FIXTURE_DB');
if(!$base||realpath(dirname($path))!==$base||!preg_match('/^browser-[a-f0-9]+\.sqlite$/D',basename($path))){http_response_code(403);exit;}
$allowed=['/hub/login','/hub/logout','/hub/dashboard','/hub/account/security','/hub/account/passkeys/options','/hub/account/passkeys/register','/hub/account/passkeys/revoke','/hub/passkeys/authenticate/options','/hub/passkeys/authenticate/finish','/hub/two-factor/challenge','/hub/two-factor/cancel'];
if(!in_array(parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH),$allowed,true)){http_response_code(404);exit;}
passkeyFixtureDatabase($path);passkeyFixtureSession();
try{App\Core\App::run();}
catch(Throwable $error){http_response_code($error instanceof App\Core\HttpException?$error->status:500);header('Content-Type: text/plain');echo 'Fixture request failed: '.$error->getMessage();}
