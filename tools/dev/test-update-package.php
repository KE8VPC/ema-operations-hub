<?php
declare(strict_types=1);
require __DIR__.'/UpdatePackage.php';
use Ema\Development\UpdatePackage;
$key=sodium_crypto_sign_keypair(); $secret=sodium_crypto_sign_secretkey($key); $public=sodium_crypto_sign_publickey($key);
$data='Synthetic package content';
$manifest=['format'=>'ema-development-update-v1','base_version'=>'1.3.42','target_version'=>'1.3.43','files'=>[
    ['path'=>'app/Core/Example.php','size'=>strlen($data),'sha256'=>hash('sha256',$data),'previous_sha256'=>null]]];
$json=json_encode($manifest,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
$count=0;
foreach(['valid','wrong-key','changed-signature','changed-payload','extra','missing','traversal','symlink','encrypted','duplicate-case','duplicate-json','whitespace-json','wrong-base','wrong-size','high-ratio'] as $case) {
    $path=tempnam(sys_get_temp_dir(),'ema-updater-test-');
    try {
        $zip=new ZipArchive(); if($zip->open($path,ZipArchive::OVERWRITE)!==true) throw new RuntimeException('Fixture ZIP failed.');
        $body=$json;
        if($case==='duplicate-json') $body=str_replace('"format":','"format":"ignored","format":',$json);
        if($case==='whitespace-json') $body=$json."\n";
        if($case==='wrong-size') { $m=$manifest;$m['files'][0]['size']++;$body=json_encode($m,JSON_UNESCAPED_SLASHES); }
        $signature=sodium_crypto_sign_detached($body,$secret);
        if($case==='changed-signature') $signature[0]=chr(ord($signature[0])^1);
        $zip->addFromString('manifest.json',$body);$zip->addFromString('manifest.sig',$signature);
        $name=$case==='traversal'?'payload/../Example.php':'payload/app/Core/Example.php';
        if($case!=='missing') $zip->addFromString($name,$case==='changed-payload'?str_repeat('x',strlen($data)):$data);
        if($case==='extra') $zip->addFromString('unexpected.php','extra');
        if($case==='duplicate-case') $zip->addFromString(strtolower($name),$data);
        if($case==='high-ratio') $zip->addFromString('payload/assets/bomb.txt',str_repeat('a',1000000));
        if($case==='symlink') $zip->setExternalAttributesName($name,ZipArchive::OPSYS_UNIX,0120777<<16);
        if($case==='encrypted' && !$zip->setEncryptionName($name,ZipArchive::EM_AES_256,'fixture-only')) throw new RuntimeException('Encryption fixture unsupported.');
        if(!$zip->close()) throw new RuntimeException('Fixture close failed.');
        $rejected=false;
        try { $result=UpdatePackage::inspect($path,$case==='wrong-key'?random_bytes(32):$public,$case==='wrong-base'?'1.3.41':'1.3.42'); }
        catch(InvalidArgumentException|JsonException){$rejected=true;}
        if($rejected!==($case!=='valid')) throw new RuntimeException('Unexpected result: '.$case);
        if($case==='valid' && (!$result['signature_verified'] || !$result['payload_verified'] || $result['installation_performed'])) throw new RuntimeException('Invalid verification summary.');
        echo "PASS $case\n"; ++$count;
    } finally { if(is_file($path)) unlink($path); }
}
sodium_memzero($secret); sodium_memzero($key);
echo "$count package checks passed; ephemeral fixtures removed, no release keys saved.\n";
