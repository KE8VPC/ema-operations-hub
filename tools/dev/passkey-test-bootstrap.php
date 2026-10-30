<?php
declare(strict_types=1);
namespace App\Core {
    class Config {
        public static array $values = ['app.base_url'=>'https://opshub.test/hub','app.base_path'=>'/hub','app.name'=>'OPSHUB local fixture','app.key'=>'1111111111111111111111111111111111111111111111111111111111111111','app.session_name'=>'opshub_passkey_fixture'];
        public static function get(string $key, mixed $default = null): mixed { return self::$values[$key] ?? $default; }
        public static function installed(): bool { return true; }
    }
    class Settings { public static array $values = ['security.2fa.operator'=>'required']; public static function get(string $key, mixed $default = null): mixed { return self::$values[$key] ?? $default; } }
    class Database { public static \PDO $pdo; public static function connection(): \PDO { return self::$pdo; } }
    class AgencyWorkspace { public static function ready(): bool { return false; } public static function effectiveUser(array $user): array { return $user; } public static function reset(): void {} public static function guard(string $path): void {} }
    class AgencyPreview { public static function active(): bool { return false; } public static function effectiveUser(array $user): array { return $user; } public static function reset(): void {} public static function guard(string $path): void {} }
    class AgencyScope { public static function resetCaches(): void {} }
    class AgencyModules { public static function permissionAllowed(string $permission, int $org): bool { return true; } }
    class SingleAgencyMode {
        public static function enabled(): bool { return true; } public static function organizationId(): int { return 1; }
        public static function allowsUser(int $id): bool { $q = Database::connection()->prepare('SELECT organization_id FROM users WHERE id=?'); $q->execute([$id]); return (int)$q->fetchColumn() === 1; }
        public static function requireOrganization(int $id):void{if($id!==1)throw new HttpException(403,'Fixture agency mismatch');}
    }
    class ModuleRegistry { public static function enabled(): array { return []; } public static function available(): array { return []; } public static function catalog():array{return [];} public static function boot(): void {} public static function routes(array $reserved = []): array { return []; } }
    class ErrorHandler { public static array $errors = []; public static function log(\Throwable $error, string $context = ''): void { self::$errors[] = $context.': '.$error->getMessage(); } }
    class Audit { public static array $events = []; public static function log(...$arguments): void { self::$events[] = $arguments; } }
    class EmailManager { public static function queue(...$arguments): void {} }
    class View {
        public static function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
        public static function render(string $view, array $data = [], string $layout = 'app'): void {
            extract($data); ob_start(); require ROOT_PATH.'/app/Views/'.$view.'.php'; $body = ob_get_clean();
            echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body><main class="container py-3">';
            if ($notice = Session::pullFlash('success')) echo '<p role="status">'.self::e($notice).'</p>';
            echo $body;
            if (Auth::check()) echo '<form method="post" action="/hub/logout" class="mt-4">'.Csrf::field().'<button type="submit">Fixture sign out</button></form>';
            echo '</main></body></html>';
        }
    }
}
namespace App\Controllers {
    class HomeController {
        public function dashboard(): void { \App\Core\Auth::requireLogin(); echo '<h1>Verified fixture dashboard</h1><p>Fictional account '.(int)\App\Core\Auth::user()['id'].'</p><a href="/hub/account/security">Account security</a>'; }
    }
}
namespace {
    if (!in_array(PHP_SAPI, ['cli','cli-server'], true)) throw new RuntimeException('CLI fixtures only');
    if (!defined('ROOT_PATH')) define('ROOT_PATH', dirname(__DIR__, 2));
    define('PASSKEY_FIXTURE_PASSWORD', 'Synthetic fixture password 123!');
    date_default_timezone_set('UTC');
    spl_autoload_register(static function(string $class): void {
        if (str_starts_with($class, 'App\\')) { $file = ROOT_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php'; if (is_file($file)) require $file; }
    });
    class PasskeyFixturePdo extends PDO {
        public bool $failSchema = false;
        public function prepare(string $sql, array $options = []): PDOStatement|false {
            if ($this->failSchema && str_contains($sql, 'sqlite_master')) throw new PDOException('Synthetic schema-read failure');
            $sql = str_replace(' FOR UPDATE', '', $sql);
            $sql = str_replace('DATE_SUB(NOW(),INTERVAL 15 MINUTE)', "datetime('now','-15 minutes')", $sql);
            $sql = str_replace('TIMESTAMPDIFF(SECOND,last_activity_at,NOW())', "CAST(strftime('%s','now')-strftime('%s',last_activity_at) AS INTEGER)", $sql);
            $sql = str_replace(' > ?', ' > CAST(? AS INTEGER)', $sql);
            $sql = preg_replace('/ ON DUPLICATE KEY UPDATE .+$/s', ' ON CONFLICT(session_id) DO UPDATE SET user_id=excluded.user_id,ip_address=excluded.ip_address,user_agent=excluded.user_agent,last_activity_at=excluded.last_activity_at,revoked_at=NULL', $sql);
            return parent::prepare($sql, $options);
        }
    }
    function passkeyFixtureDatabase(string $path = ':memory:'): PDO {
        $pdo = new PasskeyFixturePdo('sqlite:'.$path, null, null, [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
        $pdo->sqliteCreateFunction('NOW', static fn(): string => gmdate('Y-m-d H:i:s'));
        App\Core\Database::$pdo = $pdo;
        if (!$pdo->query("SELECT 1 FROM sqlite_master WHERE type='table' AND name='users'")->fetchColumn()) {
            $pdo->exec("CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT);INSERT INTO organizations VALUES(1,'Fictional agency'),(2,'Other fixture agency');
            CREATE TABLE users(id INTEGER PRIMARY KEY,organization_id INT,name TEXT,email TEXT,password_hash TEXT,is_active INT DEFAULT 1,failed_login_attempts INT DEFAULT 0,locked_until TEXT,last_login_at TEXT,two_factor_enabled INT DEFAULT 0,two_factor_secret TEXT,two_factor_required INT DEFAULT 1,two_factor_deadline TEXT,two_factor_last_step INT,must_change_password INT DEFAULT 0,email_verified_at TEXT);
            CREATE TABLE roles(id INT PRIMARY KEY,name TEXT,slug TEXT);INSERT INTO roles VALUES(1,'Operator','operator');
            CREATE TABLE user_roles(user_id INT,role_id INT);INSERT INTO user_roles VALUES(1,1),(2,1),(3,1);
            CREATE TABLE app_sessions(session_id TEXT PRIMARY KEY,user_id INT,ip_address TEXT,user_agent TEXT,created_at TEXT,last_activity_at TEXT,revoked_at TEXT);
            CREATE TABLE two_factor_attempts(id INTEGER PRIMARY KEY,user_id INT,email_hash TEXT,ip_address TEXT,succeeded INT,created_at TEXT);
            CREATE TABLE two_factor_recovery_codes(id INTEGER PRIMARY KEY,user_id INT,code_hash TEXT,created_at TEXT,used_at TEXT);");
            $q = $pdo->prepare('INSERT INTO users(id,organization_id,name,email,password_hash) VALUES(?,?,?,?,?)');
            foreach ([1,2,3] as $id) $q->execute([$id,$id===3?2:1,'Fictional user '.$id,'fixture-'.$id.'@example.invalid',password_hash(PASSKEY_FIXTURE_PASSWORD,PASSWORD_DEFAULT)]);
            $sql = file_get_contents(ROOT_PATH.'/database/migrations/114_passkey_credentials.sql');
            $sql = str_replace('BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY', 'INTEGER PRIMARY KEY AUTOINCREMENT', $sql);
            $sql = str_replace('BIGINT UNSIGNED', 'INTEGER', $sql);
            $sql = preg_replace('/VARBINARY\(\d+\)/', 'BLOB', $sql);
            $sql = str_replace(' CHARACTER SET ascii COLLATE ascii_bin', '', $sql);
            $sql = preg_replace('/,\s*INDEX [^\n]+/', '', $sql);
            $sql = preg_replace('/ ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci/', '', $sql);
            $pdo->exec($sql);
        }
        return $pdo;
    }
    function passkeyFixtureSession(): void {
        $dir = ROOT_PATH.'/outputs/passkey-checks/sessions'; if (!is_dir($dir)) mkdir($dir,0700,true);
        session_save_path($dir); $_SERVER['HTTPS']='on'; $_SERVER['REMOTE_ADDR']='127.0.0.1'; $_SERVER['HTTP_USER_AGENT']='Synthetic passkey fixture';
        App\Core\Session::start();
    }
    /** Synthetic authenticator for verifier unit tests only; never used by the app. */
    final class SyntheticPasskey {
        public \OpenSSLAsymmetricKey $private; public string $id; private string $cose;
        public function __construct() {
            $this->private = openssl_pkey_new(['private_key_type'=>OPENSSL_KEYTYPE_EC,'curve_name'=>'prime256v1']);
            $public = openssl_pkey_get_details($this->private); $this->id = random_bytes(32);
            $this->cose = hex2bin('a5010203262001215820').$public['ec']['x'].hex2bin('225820').$public['ec']['y'];
        }
        private static function text(string $value): string { return chr(0x60+strlen($value)).$value; }
        private static function bytes(string $value): string { return (strlen($value)<256?"\x58".chr(strlen($value)):"\x59".pack('n',strlen($value))).$value; }
        public function create(array $options, int $flags = 0x45): array {
            $data = hash('sha256',$options['rp']['id'],true).chr($flags).pack('N',0).str_repeat("\0",16).pack('n',strlen($this->id)).$this->id.$this->cose;
            $object = "\xa3".self::text('fmt').self::text('none').self::text('attStmt')."\xa0".self::text('authData').self::bytes($data);
            $json = json_encode(['type'=>'webauthn.create','challenge'=>$options['challenge'],'origin'=>'https://opshub.test','crossOrigin'=>false]);
            return ['type'=>'public-key','id'=>App\Core\PasskeyProtocol::encode($this->id),'rawId'=>App\Core\PasskeyProtocol::encode($this->id),'response'=>['clientDataJSON'=>App\Core\PasskeyProtocol::encode($json),'attestationObject'=>App\Core\PasskeyProtocol::encode($object)]];
        }
        public function get(array $options, string $handle, int $count = 1, int $flags = 5, array $changes = []): array {
            $client = ['type'=>'webauthn.get','challenge'=>$options['challenge'],'origin'=>'https://opshub.test','crossOrigin'=>false];
            $client = array_replace($client,$changes); $json = json_encode($client);
            $data = hash('sha256',$options['rpId'],true).chr($flags).pack('N',$count); $signature = '';
            if(!openssl_sign($data.hash('sha256',$json,true),$signature,$this->private,OPENSSL_ALGO_SHA256))throw new RuntimeException('Synthetic signing failed');
            return ['type'=>'public-key','id'=>App\Core\PasskeyProtocol::encode($this->id),'rawId'=>App\Core\PasskeyProtocol::encode($this->id),'response'=>['clientDataJSON'=>App\Core\PasskeyProtocol::encode($json),'authenticatorData'=>App\Core\PasskeyProtocol::encode($data),'signature'=>App\Core\PasskeyProtocol::encode($signature),'userHandle'=>App\Core\PasskeyProtocol::encode($handle)]];
        }
    }
}
