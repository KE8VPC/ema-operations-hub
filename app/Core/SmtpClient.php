<?php
declare(strict_types=1);
namespace App\Core;

final class SmtpClient
{
    /** @param array{host:string,port:int,encryption:string,username:string,password:string,from_email:string,from_name:string,reply_to:string} $config */
    public function send(array $config,string $toEmail,string $toName,string $subject,string $textBody,?string $htmlBody=null):void
    {
        $host=$config['host'];$port=$config['port'];$encryption=$config['encryption'];
        $target=($encryption==='tls'?'tls://':'').$host.':'.$port;
        $context=stream_context_create(['ssl'=>['verify_peer'=>true,'verify_peer_name'=>true,'peer_name'=>$host,'allow_self_signed'=>false]]);
        $socket=@stream_socket_client($target,$errorNumber,$errorMessage,12,STREAM_CLIENT_CONNECT,$context);
        if(!is_resource($socket))throw new \RuntimeException('SMTP connection failed: '.($errorMessage?:'connection unavailable').'.');
        stream_set_timeout($socket,20);
        try{
            $this->expect($socket,[220]);
            $ehlo=$this->command($socket,'EHLO ema-operations-hub',[250]);
            if($encryption==='starttls'){
                if(!str_contains(strtoupper($ehlo),'STARTTLS'))throw new \RuntimeException('SMTP server did not advertise STARTTLS.');
                $this->command($socket,'STARTTLS',[220]);
                if(!stream_socket_enable_crypto($socket,true,STREAM_CRYPTO_METHOD_TLS_CLIENT))throw new \RuntimeException('SMTP TLS negotiation failed.');
                $this->command($socket,'EHLO ema-operations-hub',[250]);
            }
            if($config['username']!==''){
                $this->command($socket,'AUTH LOGIN',[334]);
                $this->command($socket,base64_encode($config['username']),[334],false);
                $this->command($socket,base64_encode($config['password']),[235],false);
            }
            $this->command($socket,'MAIL FROM:<'.$config['from_email'].'>',[250]);
            $this->command($socket,'RCPT TO:<'.$toEmail.'>',[250,251]);
            $this->command($socket,'DATA',[354]);
            $boundary='ema_'.bin2hex(random_bytes(12));
            $headers=[
                'Date: '.date(DATE_RFC2822),
                'From: '.$this->mailbox($config['from_name'],$config['from_email']),
                'To: '.$this->mailbox($toName,$toEmail),
                'Reply-To: '.$this->mailbox('',$config['reply_to']?:$config['from_email']),
                'Subject: '.$this->encodeHeader($subject),
                'Message-ID: <'.bin2hex(random_bytes(16)).'@'.preg_replace('/[^A-Za-z0-9.-]/','',$host).'>',
                'MIME-Version: 1.0',
            ];
            if($htmlBody!==null&&$htmlBody!==''){
                $headers[]='Content-Type: multipart/alternative; boundary="'.$boundary.'"';
                $body="--$boundary\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n".$textBody."\r\n--$boundary\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: 8bit\r\n\r\n".$htmlBody."\r\n--$boundary--";
            }else{$headers[]='Content-Type: text/plain; charset=UTF-8';$headers[]='Content-Transfer-Encoding: 8bit';$body=$textBody;}
            $message=implode("\r\n",$headers)."\r\n\r\n".$this->normalize($body);
            $message=preg_replace('/(?m)^\./','..',$message)??$message;
            fwrite($socket,$message."\r\n.\r\n");$this->expect($socket,[250]);
            // DATA acceptance is final; a failed disconnect must not requeue accepted mail.
            try{@$this->command($socket,'QUIT',[221]);}catch(\RuntimeException){}
        }finally{fclose($socket);}
    }

    private function command($socket,string $command,array $expected,bool $logSafe=true):string
    {
        if(fwrite($socket,$command."\r\n")===false)throw new \RuntimeException('SMTP command could not be written.');
        return $this->expect($socket,$expected,$logSafe?$command:'protected credential');
    }
    private function expect($socket,array $expected,string $command='connection'):string
    {
        $response='';$code=0;
        do{$line=fgets($socket,4096);if($line===false){$meta=stream_get_meta_data($socket);throw new \RuntimeException($meta['timed_out']?'SMTP response timed out.':'SMTP connection closed unexpectedly.');}$response.=$line;$code=(int)substr($line,0,3);$more=isset($line[3])&&$line[3]==='-';}while($more);
        if(!in_array($code,$expected,true))throw new \RuntimeException('SMTP rejected '.$command.' with response '.$code.'.');
        return $response;
    }
    private function mailbox(string $name,string $email):string{return $name===''?'<'.$email.'>':$this->encodeHeader($name).' <'.$email.'>';}
    private function encodeHeader(string $value):string{return preg_match('/[^\x20-\x7E]/',$value)?'=?UTF-8?B?'.base64_encode($value).'?=':str_replace(["\r","\n"],' ',$value);}
    private function normalize(string $value):string{return preg_replace("~\r?\n~","\r\n",$value)??$value;}
}
