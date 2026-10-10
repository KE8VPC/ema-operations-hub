<?php
declare(strict_types=1);
require __DIR__.'/../../app/Core/HttpException.php';
require __DIR__.'/../../app/Core/View.php';
require __DIR__.'/../../app/Core/EmailTemplates.php';
use App\Core\EmailTemplates;
$count=0;
$check=function(bool $ok,string $label)use(&$count):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";$count++;};
$clean=EmailTemplates::clean('<script>alert(1)</script><p onclick="bad()" style="position:fixed">Hello <strong>Mike</strong></p><a href="javascript:alert(1)">bad</a><a href="https://example.org/">good</a><img src="https://example.org/tracker">');
$check(!str_contains($clean,'script')&&!str_contains($clean,'onclick')&&!str_contains($clean,'style=')&&!str_contains($clean,'img')&&!str_contains($clean,'javascript:'),'Unsafe tags, attributes and links removed');
$check(str_contains($clean,'<strong>Mike</strong>')&&str_contains($clean,'href="https://example.org/"'),'Simple formatting and HTTPS links retained');
$values=['prefix'=>'[OPSHUB]','intro'=>'<p>Agency notice</p>','footer'=>'<p>Contact your administrator.</p>'];
[$subject,$text,$html]=EmailTemplates::apply('security','Account link',"Keep this secret link\nhttps://example.org/token",'<p><a href="https://example.org/token">Original link</a></p>',$values);
$check($subject==='[OPSHUB] Account link','Subject keeps original classification');
$check(str_contains($html,'https://example.org/token')&&str_contains($text,'https://example.org/token'),'Original protected links survive customization');
$check(str_starts_with($text,'Agency notice')&&str_ends_with($text,'Contact your administrator.'),'Plain text contains introduction and footer');
[$subject,$text,$html]=EmailTemplates::apply('system','Original','<unsafe>& text',null,$values);
$check(str_contains($html,'&lt;unsafe&gt;&amp; text'),'Plain-only original content escaped for HTML');
$check(EmailTemplates::apply('system','Original','Text',null,['prefix'=>'','intro'=>'','footer'=>''])===['Original','Text',null],'Default keeps original message unchanged');
$check(str_contains(EmailTemplates::clean('<p>County café — résumé</p>'),'café — résumé'),'Unicode retained');
$rejected=false;try{EmailTemplates::clean(str_repeat('a',20001));}catch(App\Core\HttpException){$rejected=true;}$check($rejected,'Oversized template rejected');
echo "$count email template checks passed. No email sent.\n";

$context=['recipient'=>'Mike <script>bad</script>','incident_number'=>'TEST-001','incident_name'=>'Training <img src=x>','agency'=>'Team A','rule_name'=>'Team A paging','file_name'=>'page.mp3','status'=>'Ready','url'=>'https://example.org/audio.mp3','link_label'=>'Listen'];
foreach(array_keys(EmailTemplates::TYPES) as $type){
    $values=EmailTemplates::defaults($type)+['prefix'=>'','intro'=>'','footer'=>''];
    EmailTemplates::validate($type,$values);
    [$subject,$text,$html]=EmailTemplates::apply($type,'Original subject','Original body https://example.org/original','<p>Original body <a href="https://example.org/original">link</a></p>',$values,$context);
    $check(!str_contains($subject,'{{')&&!str_contains($html??'','{{')&&!str_contains($text,'{{'),$type.' default renders all placeholders');
    $check(!str_contains($html??'','<img')&&!str_contains($html??'','<script'),$type.' metadata is HTML escaped');
    if(isset(EmailTemplates::placeholders($type)['action_link']))$check(str_contains($html??'','href="https://example.org/audio.mp3"')&&str_contains($text,'https://example.org/audio.mp3'),$type.' required link included in both formats');
}
$values=['subject'=>'Custom {{agency}} notification','body'=>'<p>Hello {{recipient}}</p><p>{{action_link}}</p>','prefix'=>'','intro'=>'','footer'=>''];
[$subject,$text,$html]=EmailTemplates::apply('pager_detected','Old subject','Old body',null,$values,$context);
$check($subject==='Custom Team A notification'&&!str_contains($text,'Old body'),'Custom subject and body replace original wording');
$check(str_contains($html,'&lt;script&gt;bad&lt;/script&gt;'),'Recipient placeholder cannot inject HTML');
foreach([['subject'=>'Valid','body'=>'<p>No required link</p>'],['subject'=>'{{unknown}}','body'=>'<p>{{action_link}}</p>'],['subject'=>"Bad\nsubject",'body'=>'<p>{{action_link}}</p>']] as $bad){
    $rejected=false;try{EmailTemplates::validate('pager_detected',$bad);}catch(App\Core\HttpException){$rejected=true;}$check($rejected,'Missing link, unknown placeholder or subject newline rejected');
}
echo "$count total checks passed. No email sent.\n";
