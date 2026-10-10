<?php
declare(strict_types=1);
namespace App\Core;

/** Editable message defaults with escaped values and required operational links. */
final class EmailTemplates
{
    public const TYPES = ['river_alert_external'=>'River gauge alerts - outside contacts','river_alert'=>'River gauge alerts','invitation'=>'Account invitation','recovery'=>'Password recovery','verification'=>'Email verification','incident_created'=>'New incidents','incident_shared'=>'Shared incidents','pager_detected'=>'Pager audio','failed_sign_in'=>'Failed sign-in attempts','system'=>'Other system messages'];

    public static function defaults(string $type):array
    {
        return match($type){
            'invitation'=>['subject'=>'Application invitation','body'=>'<p>An administrator invited you to OPSHUB. Use this link within 72 hours to choose a password and activate your account.</p><p>{{action_link}}</p><p>If you were not expecting this message, you can ignore it.</p>'],
            'recovery'=>['subject'=>'Password recovery','body'=>'<p>Use this link within 60 minutes to set a new password. If you did not request recovery, ignore this message.</p><p>{{action_link}}</p><p>If you were not expecting this message, you can ignore it.</p>'],
            'verification'=>['subject'=>'Verify your email address','body'=>'<p>Use this link within 24 hours to verify your email address.</p><p>{{action_link}}</p><p>If you were not expecting this message, you can ignore it.</p>'],
            'incident_created'=>['subject'=>'New incident created: {{incident_number}}','body'=>'<p>A new incident is available for your agency.</p><p>Incident: <strong>{{incident_number}}</strong><br>Name: {{incident_name}}</p><p>{{action_link}}</p>'],
            'incident_shared'=>['subject'=>'Incident shared with your agency: {{incident_number}}','body'=>'<p>An incident was shared with your agency.</p><p>Incident: <strong>{{incident_number}}</strong><br>Name: {{incident_name}}</p><p>{{action_link}}</p>'],
            'river_alert_external'=>['subject'=>'Gauge alert: {{gauge_name}} - {{level_name}}','body'=>'<p>A configured local gauge alert level was reached.</p><p>Gauge: <strong>{{gauge_name}}</strong><br>Level: {{level_name}} ({{severity}})<br>Reading: {{reading}}<br>Threshold: {{threshold}}<br>Measurement: {{measurement}}<br>Reference: {{reference}}<br>Observed: {{observed_at}}</p><p>Local monitoring level; verify conditions before operational decisions.</p>'],
            'river_alert'=>['subject'=>'Gauge alert: {{gauge_name}} - {{level_name}}','body'=>'<p>A configured local gauge alert level was reached.</p><p>Gauge: <strong>{{gauge_name}}</strong><br>Level: {{level_name}} ({{severity}})<br>Reading: {{reading}}<br>Threshold: {{threshold}}<br>Measurement: {{measurement}}<br>Reference: {{reference}}<br>Observed: {{observed_at}}</p><p>{{action_link}}</p>'],
            'pager_detected'=>['subject'=>'{{agency}} paged','body'=>'<p>New pager audio was detected for <strong>{{rule_name}}.</strong></p><p>File: {{file_name}}<br>Review status: {{status}}</p><p>{{action_link}}</p>'],
            'failed_sign_in'=>['subject'=>'Sign-in attempt blocked','body'=>'<p>A password sign-in attempt for your OPSHUB account was not accepted.</p><p>If this was not you, change your password and contact your organization administrator.</p>'],
            default=>['subject'=>'{{original_subject}}','body'=>'{{original_message}}'],
        };
    }

    public static function placeholders(string $type):array
    {
        $tokens=['recipient'=>'Recipient name'];
        return $tokens+match($type){
            'invitation','recovery','verification'=>['action_link'=>'Required account link'],
            'incident_created','incident_shared'=>['incident_number'=>'Incident number','incident_name'=>'Incident name','action_link'=>'Required incident link'],
            'river_alert_external'=>['gauge_name'=>'Gauge name','level_name'=>'Alert level name','severity'=>'Alert severity','threshold'=>'Configured threshold','measurement'=>'Measurement and datum','reference'=>'Gauge measurement reference','reading'=>'Recorded value and unit','observed_at'=>'Observation time in the site timezone'],
            'river_alert'=>['gauge_name'=>'Gauge name','level_name'=>'Alert level name','severity'=>'Alert severity','threshold'=>'Configured threshold','measurement'=>'Measurement and datum','reference'=>'Gauge measurement reference','reading'=>'Recorded value and unit','observed_at'=>'Observation time in the site timezone','action_link'=>'Required gauge link'],
            'pager_detected'=>['agency'=>'Agency name','rule_name'=>'Pager rule name','file_name'=>'Audio filename','status'=>'Review status','action_link'=>'Required audio link'],
            'failed_sign_in'=>[],
            default=>['original_subject'=>'Original subject','original_message'=>'Required original message and links'],
        };
    }

    public static function validate(string $type,array $values):void
    {
        $subject=(string)$values['subject'];$body=(string)$values['body'];
        if(trim($subject)===''||mb_strlen($subject)>200||preg_match('/[\r\n\x00]/',$subject))throw new HttpException(422,'Enter a subject on one line, up to 200 characters.');
        if(trim(self::plain($body))==='')throw new HttpException(422,'Enter message wording.');
        $allowed=array_keys(self::placeholders($type));
        foreach(['subject','body'] as $field){
            preg_match_all('/\{\{([^{}]+)\}\}/',(string)$values[$field],$matches);
            foreach($matches[1] as $token)if(!in_array($token,$allowed,true)||($field==='subject'&&in_array($token,['action_link','original_message'],true)))throw new HttpException(422,'Unknown or misplaced placeholder: '.$token.'. Use the placeholders listed below the editor.');
        }
        $required=$type==='system'?'original_message':(array_key_exists('action_link',self::placeholders($type))?'action_link':null);
        if($required&&!str_contains(self::plain($body),'{{'.$required.'}}'))throw new HttpException(422,'Keep {{'.$required.'}} in the message so its required information and link remain available.');
    }

    public static function values(string $type):array
    {
        $defaults=self::defaults($type);$legacy=in_array($type,['invitation','recovery','verification'],true)?'security':$type;
        $values=[];foreach(['prefix','intro','footer'] as $key)$values[$key]=(string)Settings::get('email.template.'.$type.'.'.$key,Settings::get('email.template.'.$legacy.'.'.$key,''));
        foreach($defaults as $key=>$default)$values[$key]=(string)(Settings::get('email.template.'.$type.'.'.$key,'')?:$default);
        return $values;
    }

    public static function clean(string $html):string
    {
        if(strlen($html)>20000 || !mb_check_encoding($html,'UTF-8'))throw new HttpException(422,'Template text must be valid text and under 20 KB.');
        if($html==='')return '';
        $doc=new \DOMDocument();$previous=libxml_use_internal_errors(true);
        try{$doc->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>',LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);}
        finally{libxml_clear_errors();libxml_use_internal_errors($previous);}
        $root=$doc->getElementsByTagName('body')->item(0);
        if(!$root)return '';
        $walk=function(\DOMNode $node)use(&$walk):void{
            foreach(iterator_to_array($node->childNodes) as $child){
                if($child instanceof \DOMElement){
                    $tag=strtolower($child->tagName);
                    if(in_array($tag,['script','style','iframe','object','embed','svg','math','form','input','button','img','link','meta'],true)){$node->removeChild($child);continue;}
                    $walk($child);
                    if(!in_array($tag,['div','p','br','strong','b','em','i','u','ul','ol','li','h2','h3','blockquote','a'],true)){
                        while($child->firstChild)$node->insertBefore($child->firstChild,$child);
                        $node->removeChild($child);continue;
                    }
                    $href=$tag==='a'?$child->getAttribute('href'):'';
                    foreach(iterator_to_array($child->attributes) as $attribute)$child->removeAttribute($attribute->name);
                    if($href!=='' && preg_match('~^https?://~i',$href) && filter_var($href,FILTER_VALIDATE_URL))$child->setAttribute('href',$href);
                }elseif(!($child instanceof \DOMText))$node->removeChild($child);
            }
        };
        $walk($root);$result='';foreach($root->childNodes as $child)$result.=$doc->saveHTML($child);
        return trim($result);
    }

    public static function plain(string $html):string
    {
        return trim(html_entity_decode(strip_tags(preg_replace('~</(?:p|div|li|h2|h3|blockquote)>|<br\s*/?>~i',"\n",$html)??$html),ENT_QUOTES|ENT_HTML5,'UTF-8'));
    }

    public static function apply(string $type,string $subject,string $text,?string $html,?array $values=null,array $context=[]):array
    {
        if(!isset(self::TYPES[$type])&&$type!=='security')$type='system';
        $values??=self::values(isset(self::TYPES[$type])?$type:'system');
        $prefix=trim((string)$values['prefix']);
        $intro=self::clean((string)$values['intro']);$footer=self::clean((string)$values['footer']);
        if(isset($values['body'],$values['subject']) && ($context!==[]||$type==='failed_sign_in'||$type==='system')){
            $body=self::clean((string)$values['body']);self::validate($type,['subject'=>$values['subject'],'body'=>$body]);
            $htmlMap=['{{original_message}}'=>$html??'<p>'.nl2br(View::e($text)).'</p>'];$textMap=['{{original_message}}'=>$text];$subjectMap=['{{original_subject}}'=>$subject];
            foreach(self::placeholders($type) as $token=>$label){
                if($token==='original_message')continue;
                $value=$token==='original_subject'?$subject:(string)($context[$token]??'');
                if($token==='action_link'){
                    $url=(string)($context['url']??'');
                    if(!preg_match('~^https?://~i',$url)||!filter_var($url,FILTER_VALIDATE_URL))throw new HttpException(422,'The email action link is unavailable.');
                    $htmlMap['{{action_link}}']='<a href="'.View::e($url).'">'.View::e($context['link_label']??'Continue to OPSHUB').'</a>';$textMap['{{action_link}}']=$url;
                }else{$htmlMap['{{'.$token.'}}']=View::e($value);$textMap['{{'.$token.'}}']=$value;$subjectMap['{{'.$token.'}}']=preg_replace('/[\r\n\x00]/',' ',$value)??'';}
            }
            $html=strtr($body,$htmlMap);$text=strtr(self::plain($body),$textMap);$subject=strtr((string)$values['subject'],$subjectMap);
        }
        if($intro===''&&$footer===''&&$prefix==='')return [$subject,$text,$html];
        $body=$html??'<p>'.nl2br(View::e($text)).'</p>';
        $parts=array_filter([self::plain($intro),$text,self::plain($footer)],static fn($part)=>$part!=='');
        return [($prefix!==''?$prefix.' ':'').$subject,implode("\n\n",$parts),$intro.$body.$footer];
    }
}
