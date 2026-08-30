<?php
declare(strict_types=1);

namespace App\Core;

final class Csrf
{
    public static function token(): string
    {
        $token = Session::get('_csrf');
        if (!$token) { $token = bin2hex(random_bytes(32)); Session::put('_csrf', $token); }
        return $token;
    }
    public static function field(): string { return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(self::token(), ENT_QUOTES, 'UTF-8') . '">'; }
    public static function verify(): void
    {
        $sent = (string) Request::input('_csrf', '');
        if ($sent === '' || !hash_equals((string) Session::get('_csrf', ''), $sent)) throw new HttpException(419, 'Your form session expired. Please try again.');
    }
}
