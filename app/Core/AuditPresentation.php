<?php
declare(strict_types=1);
namespace App\Core;
final class AuditPresentation
{
    private const GROUPABLE=['auth.login','auth.two_factor_enrollment_started','auth.two_factor_enabled'];
    private const LABELS=['auth.login'=>'Signed in','auth.logout'=>'Signed out','auth.login_failed'=>'Sign-in failed','auth.two_factor_enrollment_started'=>'Started two-factor setup','auth.two_factor_enabled'=>'Enabled two-factor authentication','auth.two_factor_challenge_started'=>'Two-factor verification requested','auth.two_factor_failed'=>'Two-factor verification failed','auth.two_factor_succeeded'=>'Two-factor verification passed','auth.two_factor_disabled'=>'Disabled two-factor authentication','system.installed'=>'Installed the site'];
    public static function label(string $action):string{return self::LABELS[$action]??ucfirst(str_replace(['.','_'],[': ',' '],$action));}
    public static function details(?string $details):string{return in_array(trim((string)$details),['','[]','{}','null'],true)?'':(string)$details;}
    public static function rows(array $logs,bool $grouped=true):array
    {
        $rows=[];
        foreach($logs as $log){
            $last=count($rows)-1;$eligible=in_array($log['action'],self::GROUPABLE,true)&&!empty($log['user_id']);$join=false;
            if($grouped&&$eligible&&$last>=0){$row=$rows[$last];$head=$row['events'][0];$actions=array_column($row['events'],'action');$newest=strtotime($head['created_at']);$older=strtotime($log['created_at']);
                $join=in_array($head['action'],self::GROUPABLE,true)&&!in_array($log['action'],$actions,true)&&!in_array('auth.login',$actions,true)&&(string)$head['user_id']===(string)$log['user_id']&&(string)$head['organization_id']===(string)$log['organization_id']&&!empty($log['ip_address'])&&$head['ip_address']===$log['ip_address']&&($head['user_agent']??'')===($log['user_agent']??'')&&$newest!==false&&$older!==false&&$newest>=$older&&$newest-$older<=300;
            }
            if($join)$rows[$last]['events'][]=$log;else $rows[]=['events'=>[$log]];
        }
        foreach($rows as &$row){$events=$row['events'];$actions=array_column($events,'action');$row['label']=count($events)===1?self::label($events[0]['action']):(in_array('auth.two_factor_enabled',$actions,true)?(in_array('auth.login',$actions,true)?'Signed in and enabled two-factor authentication':'Two-factor setup and activation'):'Signed in and started two-factor setup');}unset($row);return $rows;
    }
}
