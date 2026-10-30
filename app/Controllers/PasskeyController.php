<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth,Csrf,ErrorHandler,HttpException,Passkeys,Request,Session,Url};

final class PasskeyController
{
    private function text(string $key, int $limit = 4096): string
    {
        $value = Request::input($key, '');
        if (!is_string($value) || strlen($value) > $limit) throw new HttpException(422, 'Invalid passkey form data.');
        return $value;
    }

    private function credential(): array
    {
        try { $credential = json_decode($this->text('credential', 40000), true, 20, JSON_THROW_ON_ERROR); }
        catch (\JsonException) { throw new HttpException(422, 'Invalid passkey response.'); }
        if (!is_array($credential)) throw new HttpException(422, 'Invalid passkey response.');
        return $credential;
    }

    private function respond(callable $action, bool $authentication = false): void
    {
        header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: private, no-store');
        $started = false;
        try {
            Csrf::verify(); $started = true;
            echo json_encode(['ok'=>true] + $action(), JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        } catch (\Throwable $error) {
            if ($authentication && $started && !($error instanceof HttpException && $error->status === 429)) {
                try { Passkeys::recordFailedAuthentication(); } catch (\Throwable $loggingError) { ErrorHandler::log($loggingError, 'passkey-rate-limit'); }
            }
            $status = $error instanceof HttpException ? $error->status : 403;
            $message = $error instanceof HttpException ? $error->getMessage() : 'Passkey verification failed. Try again or use your existing sign-in method.';
            if (!$error instanceof HttpException && !$error instanceof \lbuchs\WebAuthn\WebAuthnException) { $status = 503; $message = 'The passkey operation could not be completed. Existing sign-in remains available.'; ErrorHandler::log($error, 'passkey'); }
            http_response_code($status); echo json_encode(['ok'=>false,'error'=>$message], JSON_THROW_ON_ERROR);
        }
    }

    public function registrationOptions(): void
    {
        $this->respond(function(): array {
            Auth::requireLogin();
            return ['publicKey'=>Passkeys::registrationOptions($this->text('label', 480), $this->text('current_password'), $this->text('code', 30))];
        });
    }

    public function register(): void
    {
        $this->respond(function(): array { Auth::requireLogin(); Passkeys::register($this->credential()); Session::flash('success', 'Passkey registered. Keep another sign-in method available for recovery.'); return ['redirect'=>Url::to('account/security')]; });
    }

    public function authenticationOptions(): void { $this->respond(fn(): array => ['publicKey'=>Passkeys::authenticationOptions()]); }

    public function authenticate(): void
    {
        $this->respond(function(): array { Passkeys::authenticate($this->credential()); return ['redirect'=>Url::to('dashboard')]; }, true);
    }

    public function revoke(): void
    {
        $this->respond(function(): array {
            Auth::requireLogin();
            $id = $this->text('id', 20);
            if (!ctype_digit($id) || (int)$id < 1) throw new HttpException(422, 'Choose a registered passkey.');
            Passkeys::revoke((int)$id, $this->text('current_password'), $this->text('code', 30));
            Session::flash('success', 'Passkey removed and existing sessions signed out.'); return ['redirect'=>Url::to('login')];
        });
    }
}
