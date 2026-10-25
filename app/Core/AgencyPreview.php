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
        $state=Session::get('agency_preview');if(!is_array($state))return $real;
        if((int)($state['actor_id']??0)!==(int)$real['id']||(int)($state['expires_at']??0)<=time()||!Auth::isSystemAdmin((int)$real['id'])){self::clear();Session::flash('success','Agency preview ended. Your normal account access is restored.');return $real;}
        if(self::$target!==null)return self::$target;
        $q=Database::connection()->prepare('SELECT u.*,o.name organization_name,r.name role_name FROM users u JOIN organizations o ON o.id=u.organization_id LEFT JOIN user_roles ur ON ur.user_id=u.id LEFT JOIN roles r ON r.id=ur.role_id WHERE u.id=? AND u.organization_id=? AND u.is_active=1 AND o.is_active=1 LIMIT 1');$q->execute([(int)$state['user_id'],(int)$state['organization_id']]);$target=$q->fetch();
        if(!$target||!SingleAgencyMode::allowsOrganization((int)$target['organization_id'])||Auth::isSystemAdmin((int)$target['id'])){self::clear();return $real;}return self::$target=$target;
    }
    public static function active():bool{$real=Auth::realUser();return $real&&self::effectiveUser($real)['id']!==$real['id'];}
    public static function guard(string $path):void
    {
        if($path==='/admin/agency-preview/stop')return;
        $hadPreview=is_array(Session::get('agency_preview'));$active=self::active();
        if($hadPreview&&!$active&&Request::method()!=='GET')throw new HttpException(409,'Agency access mode ended. Reload the page before making changes.');
        if($active&&(str_starts_with($path,'/account')||str_starts_with($path,'/two-factor')||str_contains($path,'/callback')||in_array($path,['/login','/password/reset','/password/forgot','/reset-password','/forgot-password','/accept-invitation','/verify-email'],true)))throw new HttpException(409,'Account security and connection callbacks are unavailable during agency preview. Return to Site Administrator first.');
    }
    public static function begin(int $organization,int $user):void
    {
        $real=Auth::realUser();if(!$real||!Auth::isSystemAdmin((int)$real['id'])||self::active())throw new HttpException(403,'Only a Site Administrator outside preview mode can start an agency preview.');
        SingleAgencyMode::requireOrganization($organization);$q=Database::connection()->prepare('SELECT 1 FROM users u JOIN organizations o ON o.id=u.organization_id WHERE u.id=? AND u.organization_id=? AND u.is_active=1 AND o.is_active=1');$q->execute([$user,$organization]);if(!$q->fetchColumn()||Auth::isSystemAdmin($user))throw new HttpException(422,'Choose an active non-Site-Administrator account belonging to the selected agency.');
        Session::forget('agency_workspace_id');Session::forget('agency_workspace_support');Session::put('agency_preview',['actor_id'=>(int)$real['id'],'user_id'=>$user,'organization_id'=>$organization,'expires_at'=>time()+1800]);Session::put('_csrf',bin2hex(random_bytes(32)));Auth::refresh();
        Audit::log('admin.agency_preview_started','user',$user,['organization_id'=>$organization,'mode'=>'delegated_edit']);
    }
}
