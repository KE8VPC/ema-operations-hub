<?php
declare(strict_types=1);
namespace App\Core;

final class AgencyPreview
{
    private static ?array $target=null;
    public static function reset():void{self::$target=null;}
    public static function clear():void{Session::forget('agency_preview');Session::put('_csrf',bin2hex(random_bytes(32)));Auth::refresh();}
    public static function effectiveUser(array $real):array
    {
        Session::forget('agency_preview');self::$target=null;return $real;
    }
    public static function active():bool{return false;}
    public static function guard(string $path):void
    {
        if(is_array(Session::get('agency_preview'))){self::clear();if(Request::method()!=='GET')throw new HttpException(409,'Member preview has been retired. Reload before making changes.');}
    }
    public static function begin(int $organization,int $user):void
    {
        Auth::requireLogin();throw new HttpException(409,'Member impersonation and agency preview have been retired.');
    }
}
