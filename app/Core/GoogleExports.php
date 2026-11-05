<?php
declare(strict_types=1);
namespace App\Core;

/** Agency-owned Google authorization shared by enabled export modules. */
final class GoogleExports
{
    private static ?\Closure $transport = null;
    public static function connection(int $org): ?array
    {
        if (!ConfigurationBackup::exists(Database::connection(),'agency_google_sheets_connections')) return null;
        $q=Database::connection()->prepare('SELECT * FROM agency_google_sheets_connections WHERE organization_id=?');$q->execute([$org]);return $q->fetch()?:null;
    }
    public static function folders(int $org): array
    {
        if (!ConfigurationBackup::exists(Database::connection(),'agency_google_export_folders')) return [];
        $q=Database::connection()->prepare('SELECT folder_id,name FROM agency_google_export_folders WHERE organization_id=? ORDER BY name');$q->execute([$org]);return $q->fetchAll();
    }
    public static function token(array $connection): string
    {
        if(empty($connection['is_enabled']))throw new HttpException(409,'Connect Google under Agency administration, Google exports first.');
        $result=self::call('https://oauth2.googleapis.com/token','POST','',http_build_query(['client_id'=>$connection['client_id'],'client_secret'=>SecretBox::decrypt($connection['encrypted_client_secret'],'google-sheets-client-secret'),'refresh_token'=>SecretBox::decrypt($connection['encrypted_refresh_token'],'google-sheets-refresh-token'),'grant_type'=>'refresh_token']),'application/x-www-form-urlencoded');
        if(empty($result['access_token']))throw new HttpException(422,'Reconnect the agency Google account. Google did not return access.');return (string)$result['access_token'];
    }
    public static function folderId(string $input): string
    {
        $input=trim($input);if($input==='root')return $input;
        if(str_starts_with($input,'https://drive.google.com/'))$input=(string)(preg_match('~/folders/([A-Za-z0-9_-]+)(?:[/?#]|$)~',$input,$m)?$m[1]:'');
        if(!preg_match('/^[A-Za-z0-9_-]{1,190}$/D',$input))throw new HttpException(422,'Choose a Google Drive folder or enter its folder link.');return $input;
    }
    public static function verifyFolder(string $token,string $id): array
    {
        $id=self::folderId($id);$folder=self::call('https://www.googleapis.com/drive/v3/files/'.rawurlencode($id).'?supportsAllDrives=true&fields=id,name,mimeType,trashed,capabilities(canAddChildren)','GET',$token);
        if(($folder['mimeType']??'')!=='application/vnd.google-apps.folder'||!empty($folder['trashed'])||empty($folder['capabilities']['canAddChildren']))throw new HttpException(422,'Google does not allow this account to save files in that folder. Choose another folder.');return $folder;
    }
    public static function destination(array $connection,string $choice,string $token): string
    {
        $id=$choice===''?(string)($connection['destination_folder_id']?:'root'):self::folderId($choice);
        if($id!=='root'){
            if(!ConfigurationBackup::exists(Database::connection(),'agency_google_export_folders'))throw new HttpException(409,'Apply System Update 104 before using export folders.');
            $q=Database::connection()->prepare('SELECT 1 FROM agency_google_export_folders WHERE organization_id=? AND folder_id=?');$q->execute([(int)$connection['organization_id'],$id]);
            if(!$q->fetchColumn()&&$id!==($connection['destination_folder_id']??null))throw new HttpException(422,'Choose a folder saved for this agency.');
            self::verifyFolder($token,$id);
        }return $id;
    }
    public static function move(string $token,string $file,string $folder): void
    {
        if($folder==='root')return;
        $meta=self::call('https://www.googleapis.com/drive/v3/files/'.rawurlencode($file).'?fields=parents&supportsAllDrives=true','GET',$token);
        $query=['addParents'=>$folder,'supportsAllDrives'=>'true','fields'=>'id'];if(!empty($meta['parents']))$query['removeParents']=implode(',',$meta['parents']);
        self::call('https://www.googleapis.com/drive/v3/files/'.rawurlencode($file).'?'.http_build_query($query),'PATCH',$token,'{}');
    }
    public static function discard(string $token,string $id): void
    {
        try{self::call('https://www.googleapis.com/drive/v3/files/'.rawurlencode($id).'?supportsAllDrives=true','DELETE',$token);}catch(\Throwable $e){error_log('Google incomplete export cleanup failed.');}
    }
    /** Convert the same server-rendered report content into a readable Docs copy. */
    public static function reportText(string $html): string
    {
        $dom=new \DOMDocument();$previous=libxml_use_internal_errors(true);
        try{$dom->loadHTML('<?xml encoding="UTF-8">'.$html,LIBXML_NONET);libxml_clear_errors();}finally{libxml_use_internal_errors($previous);}
        $walk=static function(\DOMNode $node)use(&$walk):string{
            if($node instanceof \DOMText)return preg_replace('/\s+/u',' ',$node->textContent)??'';
            if($node instanceof \DOMElement){$tag=strtolower($node->tagName);if(in_array($tag,['script','style','img'],true)||in_array('no-print',preg_split('/\s+/',$node->getAttribute('class')),true))return '';if($tag==='svg')return '[Saved graph: '.$node->getAttribute('aria-label').' - available in the Hub printable report]'."\n";if($tag==='br')return "\n";}
            $out='';foreach($node->childNodes as $child)$out.=$walk($child);
            if($node instanceof \DOMElement){if(in_array($tag,['td','th','dt'],true))$out.="\t";elseif(in_array($tag,['div','p','section','header','footer','tr','dd','li','h1','h2','h3'],true))$out.="\n";}
            return $out;
        };
        $text=trim(preg_replace('/\n[ \t]*\n(?:[ \t]*\n)+/',"\n\n",$walk($dom))??'');if(mb_strlen($text)>200000)throw new HttpException(422,'This report exceeds the Google Docs export size limit.');return $text."\n";
    }
    public static function createFormattedReport(string $token,string $title,string $html,string $folder,array $approvedImages=[],string $footerText=''):string
    {
        $document=ReportDocx::build($html,$approvedImages,$footerText);
        $metadata=['name'=>$title,'mimeType'=>'application/vnd.google-apps.document'];
        if($folder!=='root')$metadata['parents']=[$folder];
        $boundary='opshub_'.bin2hex(random_bytes(24));
        $body='--'.$boundary."\r\nContent-Type: application/json; charset=UTF-8\r\n\r\n".json_encode($metadata,JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR)."\r\n--".$boundary."\r\nContent-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document\r\n\r\n".$document."\r\n--".$boundary."--\r\n";
        $created=self::call('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&supportsAllDrives=true&fields=id,mimeType','POST',$token,$body,'multipart/related; boundary='.$boundary);
        $id=(string)($created['id']??'');
        if(!preg_match('/^[A-Za-z0-9_-]{1,190}$/D',$id))throw new HttpException(422,'Google did not return a valid document ID. Check Drive before retrying an interrupted upload.');
        if(($created['mimeType']??'')!=='application/vnd.google-apps.document'){self::discard($token,$id);throw new HttpException(422,'Google did not convert the formatted report into an editable document.');}
        return $id;
    }
    public static function call(string $url,string $method,string $token='',?string $body=null,string $contentType='application/json'): array
    {
        $host=parse_url($url,PHP_URL_HOST);if(parse_url($url,PHP_URL_SCHEME)!=='https'||!in_array($host,['oauth2.googleapis.com','www.googleapis.com','sheets.googleapis.com','docs.googleapis.com'],true))throw new \LogicException('Invalid Google service endpoint.');
        if(self::$transport)return (self::$transport)($url,$method,$token,$body,$contentType);
        if(!extension_loaded('curl'))throw new HttpException(503,'Google exports need the PHP cURL extension.');
        $ch=curl_init($url);$headers=['Accept: application/json','Content-Type: '.$contentType];if($token!=='')$headers[]='Authorization: Bearer '.$token;$response='';$overflow=false;
        curl_setopt_array($ch,[CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_HTTPHEADER=>$headers,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30,CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,CURLOPT_WRITEFUNCTION=>static function($ch,string $part)use(&$response,&$overflow):int{if(strlen($response)+strlen($part)>4194304){$overflow=true;return 0;}$response.=$part;return strlen($part);}]);if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,$body);
        $ok=curl_exec($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);unset($ch);
        if($ok===false||$overflow)throw new HttpException(422,'Google could not be reached or its response exceeded the export limit. Retry later.');
        $decoded=$response===''?[]:json_decode($response,true);if($status<200||$status>=300){$message=(string)($decoded['error']['message']??'Check Google API enablement, account access, and reconnect if necessary.');throw new HttpException(422,'Google returned HTTP '.$status.': '.mb_substr($message,0,350));}
        if(!is_array($decoded))throw new HttpException(422,'Google returned an unreadable response.');return $decoded;
    }
}
