<?php
declare(strict_types=1);

// Fixed, one-time obsolete source cleanup. Never accepts paths from a request.
final class OpshubObsoleteFileCleanup
{
    private static function textHash(string $path):string
    {
        $content=file_get_contents($path);if($content===false)throw new RuntimeException('Cannot read cleanup file.');
        return hash('sha256',str_replace("\r\n","\n",$content));
    }
    public static function inspect(string $root,array $manifest):array
    {
        $root=realpath($root);if($root===false)throw new RuntimeException('Site root was not found.');
        $result=['files'=>[],'missing'=>0,'bytes'=>0,'blocked'=>[]];
        foreach($manifest as $relative=>$hash){
            if(!preg_match('~^(?:public/assets/vendor/tinymce/[A-Za-z0-9_./-]+\.(?:js|ts)|app/data/neris/[A-Za-z0-9_.-]+\.json|docs/PACKAGE-[A-Za-z0-9_.-]+\.md)$~D',$relative)||str_contains($relative,'..'))throw new RuntimeException('Invalid cleanup manifest.');
            $path=$root;$unsafe=false;
            foreach(explode('/',$relative) as $part){$path.='/'.$part;if(is_link($path)){$unsafe=true;break;}}
            if($unsafe){$result['blocked'][]=$relative.' (symbolic link)';continue;}
            if(!file_exists($path)){$result['missing']++;continue;}
            $resolved=realpath($path);
            if(!is_file($path)||$resolved===false||!str_starts_with(str_replace('\\','/',$resolved),str_replace('\\','/',$root).'/')){$result['blocked'][]=$relative.' (invalid file)';continue;}
            if(!hash_equals($hash,self::textHash($path))){$result['blocked'][]=$relative.' (file differs from the obsolete original)';continue;}
            if(str_starts_with($relative,'app/data/neris/')){
                $retained=$root.'/modules/neris-reporting/data/'.basename($relative);
                if(!is_file($retained)||!hash_equals($hash,self::textHash($retained))){$result['blocked'][]=$relative.' (matching module copy is missing)';continue;}
            }
            if(str_ends_with($relative,'.js')){
                $retained=substr($path,0,-3).'.min.js';
                if(!is_file($retained)){$result['blocked'][]=$relative.' (minified copy is missing)';continue;}
            }
            $result['files'][]=$path;$result['bytes']+=filesize($path);
        }
        return $result;
    }
    public static function run(string $root,array $manifest,string $marker):array
    {
        $root=realpath($root);if($root===false)throw new RuntimeException('Site root was not found.');
        $root=str_replace('\\','/',$root);$marker=str_replace('\\','/',$marker);
        $expected=$root.'/storage/cache/obsolete-source-cleanup-20261010.done';
        if($marker!==$expected)throw new RuntimeException('Invalid completion marker.');
        foreach([$root.'/storage',$root.'/storage/cache',$marker,$marker.'.lock'] as $path)if(is_link($path))throw new RuntimeException('Cleanup storage cannot be a symbolic link.');
        if(!is_dir(dirname($marker)))throw new RuntimeException('Storage/cache must exist.');
        $lock=fopen($marker.'.lock','c');if(!$lock)throw new RuntimeException('Cannot open cleanup lock.');
        try{
            if(!flock($lock,LOCK_EX|LOCK_NB))throw new RuntimeException('Cleanup is already running.');
            clearstatcache(true,$marker);if(file_exists($marker))throw new RuntimeException('This cleanup has already completed.');
            $check=self::inspect($root,$manifest);
            if($check['blocked'])throw new RuntimeException('No files deleted. Resolve these items first: '.implode('; ',$check['blocked']));
            $deleted=0;
            foreach($check['files'] as $path){
                // Repeat all checks immediately before each deletion.
                $relative=substr(str_replace('\\','/',$path),strlen(str_replace('\\','/',$root))+1);
                $verify=self::inspect($root,[$relative=>$manifest[$relative]]);
                if($verify['blocked'])throw new RuntimeException('A file changed during cleanup. Completed deletions are safe to retry.');
                if($verify['missing'])continue;
                if(!unlink($path))throw new RuntimeException('Unable to remove '.$relative.'. Correct file permissions and retry.');
                $deleted++;
            }
            $summary=['deleted'=>$deleted,'already_absent'=>$check['missing'],'bytes'=>$check['bytes'],'completed_at'=>date(DATE_ATOM)];
            if(file_put_contents($marker,json_encode($summary,JSON_THROW_ON_ERROR)."\n",LOCK_EX)===false)throw new RuntimeException('Files cleaned, but completion marker could not be saved.');
            return $summary;
        }finally{flock($lock,LOCK_UN);fclose($lock);}
    }
}
if(defined('OPSHUB_CLEANUP_TEST'))return;
$manifest=[
    'public/assets/vendor/tinymce/tinymce.js'=>'e58e6b8748ed13490c01306de13e9744757874c2f0211c7ccdecad123057e8e6',
    'public/assets/vendor/tinymce/icons/default/icons.js'=>'9c065d0169f63eedfca8f1e0ce4ca7318297d326a36021f76335117bd5fd6f85',
    'public/assets/vendor/tinymce/models/dom/model.js'=>'9cdc5b5a7ceaa6daa55298ad21c1aa52343e4406460b99e927ca18f2e778a8dd',
    'public/assets/vendor/tinymce/plugins/accordion/plugin.js'=>'9ddf119478c0a7d7e2733dd28f6dd2331d421dddefdb9f33ec8aeeb1ec094416',
    'public/assets/vendor/tinymce/plugins/advlist/plugin.js'=>'76c79d422caef29a6fb79da5a745096697be7ab0f42b607780dd9837ea25845b',
    'public/assets/vendor/tinymce/plugins/anchor/plugin.js'=>'2c145d7596f9ac346ff3c4ce18f45f125dd0fa5b1729ec4cb8327ea6a08c3a1c',
    'public/assets/vendor/tinymce/plugins/autolink/plugin.js'=>'e56c28b011dba1c1937f69d3e9bc8ae0ed6f967c6f0663b145ec62c7417235b0',
    'public/assets/vendor/tinymce/plugins/autoresize/plugin.js'=>'4b5717415e2a8f7449047c11c7cb133ae1a6ad43a434f52467559f4f78824477',
    'public/assets/vendor/tinymce/plugins/autosave/plugin.js'=>'07ffa654da3a2c1f36499d89870b1d579b0a68e78072b3b0e43623a1d283535f',
    'public/assets/vendor/tinymce/plugins/charmap/plugin.js'=>'c66eff95e6f0437454f2d72ec57761471e1a9ae14e7a831177d21dc161eecbaa',
    'public/assets/vendor/tinymce/plugins/code/plugin.js'=>'eb4d8e44aafe7928c865cae1ef37bf06038d3cafa4a17555b79480ed7f32035e',
    'public/assets/vendor/tinymce/plugins/codesample/plugin.js'=>'dcdb19dc07fbe0a16623b259c46b3b1299daab7254ec9bdc592f6cb36f36e2db',
    'public/assets/vendor/tinymce/plugins/directionality/plugin.js'=>'7c35b06e40da21e430225e70ab4ad623ec8a12b3127e795aa08eaedb0589eb5a',
    'public/assets/vendor/tinymce/plugins/emoticons/plugin.js'=>'2ed1b11f3bea064be3727f973b619036304785309636ce573356afaf28c5d11b',
    'public/assets/vendor/tinymce/plugins/emoticons/js/emojiimages.js'=>'1d44ab30313f80f161cdbd4aa19b82106c5b44b0d3570ec42b4c6b9cb57630bc',
    'public/assets/vendor/tinymce/plugins/emoticons/js/emojis.js'=>'71dfd8d602e857ef92b36fae2bfa4179de5ecef999bef90a51b88d66501f78d8',
    'public/assets/vendor/tinymce/plugins/fullscreen/plugin.js'=>'10b530830d61c2254103a930efd7c165112b347b13465c0375d2ade5c121e6c4',
    'public/assets/vendor/tinymce/plugins/help/plugin.js'=>'346d5cb68461864e52f6d2bbb7ec50bc3f3641f5908d0d810908ed4705fe2cad',
    'public/assets/vendor/tinymce/plugins/image/plugin.js'=>'ce5ea198b614d12bee1a29c0a065ee57ce7010e7ea7f74864e75a5dbe607a16f',
    'public/assets/vendor/tinymce/plugins/importcss/plugin.js'=>'8742eae24449922c0a96c29254ae24e0d4ff7defee70fc7e6364eb81317ec5b3',
    'public/assets/vendor/tinymce/plugins/insertdatetime/plugin.js'=>'b0eaa8eb0bbc0fd9b7d0b8fef2e09990d92eb29a723d8ec02185a6c46977a960',
    'public/assets/vendor/tinymce/plugins/link/plugin.js'=>'81e58df7864bf20732e9b5920179bd4f4d896c697c3d9e9202e5e8a2c04adfa1',
    'public/assets/vendor/tinymce/plugins/lists/plugin.js'=>'19605708637a03ff167346847aafe619635528f1fdc965fef93ef261eb006e9d',
    'public/assets/vendor/tinymce/plugins/media/plugin.js'=>'be8efd2239d1dacebb5696716c3385531f5d1ab14f028d08e1139ff8b54cec0f',
    'public/assets/vendor/tinymce/plugins/nonbreaking/plugin.js'=>'6aad00eeb8673f51c083a24338ac2da3b6db8a99960512111454cdfe70be5e33',
    'public/assets/vendor/tinymce/plugins/pagebreak/plugin.js'=>'803c0011e9f6e31890e866993b87ec8d63101f50581b96b3946f0dcd204e876b',
    'public/assets/vendor/tinymce/plugins/preview/plugin.js'=>'38765a23b868eb76891655cd24adaffdf5ffe360348148e4f4d3a2c6b83dfd23',
    'public/assets/vendor/tinymce/plugins/quickbars/plugin.js'=>'0a063c81542cf51e204bdaf4b8185f9f620759cd123d3acaab440422339919ea',
    'public/assets/vendor/tinymce/plugins/save/plugin.js'=>'aa09175ba8b6880d6084ccbf2209e4614010da5d63f4a36637692f33bbd48be1',
    'public/assets/vendor/tinymce/plugins/searchreplace/plugin.js'=>'1ff9ad8a3eef673ced9d9ef07f569e08115f569d3be44efe3498732bcc8dbd4d',
    'public/assets/vendor/tinymce/plugins/table/plugin.js'=>'82757ee9829d96ccc7ae6359570556b23a4409c3fae6eb38544c004461b4c6db',
    'public/assets/vendor/tinymce/plugins/visualblocks/plugin.js'=>'98135c98850a9bbbb7799be4ea8f1c6e5aa3d16192a0c50c37d89ad74f538282',
    'public/assets/vendor/tinymce/plugins/visualchars/plugin.js'=>'6bbc5b43650e0c50216cdea2062425a200e1c4a3d9e34776074b49b67eecf937',
    'public/assets/vendor/tinymce/plugins/wordcount/plugin.js'=>'63a19b3a44148ed092d251c280676555d64bf920689ebccc3a9b342b2e3c05fc',
    'public/assets/vendor/tinymce/themes/silver/theme.js'=>'f86c60fc1d8e71a93a7857955c374eb3b288400c399cdbc0cab5bea09e0a550a',
    'docs/PACKAGE-1.3.10.md'=>'d7269fa715808183fc2b5a6c233cac8c494fd6bc3b1d35ccc62860a6f3da54e3',
    'docs/PACKAGE-1.3.11.md'=>'1fa7b16150253f3b492175c1f8a276a629d92dfa2cb26374a51692dd4c3331e8',
    'docs/PACKAGE-1.3.12.md'=>'aeb78cb3c01e36ad4d85e6ed307c9c810f5f46e9662ef9d6f5fbd29074190138',
    'docs/PACKAGE-1.3.13.md'=>'a0b7b602176db62b9ce8d5bb1d43c2b8451c2f28d65cdeeae6ab2d125258e755',
    'docs/PACKAGE-1.3.2.md'=>'362e8b6b8672939f20578bcde9dd95a7d7f4f7f4a92894fcf6bc91ed705db52b',
    'docs/PACKAGE-1.3.20-CLEAN.md'=>'21c958af6a29d4976a414d26d74aff7ef9288167ac0eacabbf86e1d6954d6e78',
    'docs/PACKAGE-1.3.3.md'=>'be33ac4c7bfc92929c38fae32640b8334cf5679da0015de25563573a9c7a0e7d',
    'docs/PACKAGE-1.3.4.md'=>'a615bb3b0bda165753decb4da45e63cf84b4bff8a210f85ca7340db060ef91e3',
    'docs/PACKAGE-1.3.5.md'=>'400fb602bc90bed327111a8a3bb7800be66add2618e2bf8375de8ff1f273d8b0',
    'docs/PACKAGE-1.3.6.md'=>'e303a685a655457d4d3bb2b072c0646022ea4b00d936a1639e641237725e8e48',
    'docs/PACKAGE-1.3.7-OPENFREEMAP-BETA-CLEAN.md'=>'b64ed757de50dbfdde831abe46e667cc47cc4973a00f6bcbc437efd23b4270f2',
    'docs/PACKAGE-1.3.7.md'=>'233d6fbaaf68721f7bd764c443f2613f2173e4382801d076e7daca47b0e1a486',
    'docs/PACKAGE-1.3.8.md'=>'cc76153b89b91982c4dc84fd7dbfa7c33847de588d081a5d6aefaeac8db1c92e',
    'docs/PACKAGE-1.3.9.md'=>'d13a969673bbc0cbf0641314362049d1a5e08d9974137b84cf7495ca64e07241',
    'docs/PACKAGE-DAMAGE-ASSESSMENT-1.0.0-BETA.md'=>'5e157bfa5689144327fb6c634daeccab03a3584a811a432df726f94a334c4ba5',
    'docs/PACKAGE-DAMAGE-ASSESSMENT-1.1.0-BETA.md'=>'6eeda69d06273289452ca54c1018e8362b36f5d522d745a8dd3fd2c7047499bb',
    'docs/PACKAGE-DAMAGE-ASSESSMENT-1.2.0-BETA.md'=>'3b3d49a318fa93ce33e00d4ed9454bc191ecf4977d968248e4c3afc48026c040',
    'docs/PACKAGE-DAMAGE-ASSESSMENT-1.3.0-BETA.md'=>'ff02f977ad11cbe505b41173e5fdc65a708b511dcc3085271038fbbe8bd6a187',
    'docs/PACKAGE-OPERATIONAL-MAPPING-1.0.1-BETA.md'=>'cd6e5890bb47dbca85b8ddd65b7885404c02b87c748af14227d94770389aa81a',
    'docs/PACKAGE-OPERATIONAL-MAPPING-1.1.0-BETA.md'=>'cbf5aa1ef0fd44b89f80c41934cd0056949fc19b9e020d092db9a7494711cd15',
    'docs/PACKAGE-SITUATIONAL-AWARENESS-0.3.0-ALPHA.md'=>'3949083be6e29decaac05b4e42efed9dffe1d60f72f6447ecb0d374f3ec518d3',
    'app/data/neris/base-reference-1.5.1.json'=>'a24d79f4f69ffa8cc70147215896040e5a65dade4618140534e3fdf8538cb76c',
    'app/data/neris/casualty-reference-1.5.1.json'=>'cab5ee71bfbe82ff8a182e4459477a6f06fd0b9e25aef36572a12188186225ac',
    'app/data/neris/exposure-reference-1.5.1.json'=>'9e300f360ebc64a9f8cc4147afb9509788c8d2dff2cacd8d7f8f6dfd3108f76a',
    'app/data/neris/fire-reference-1.5.1.json'=>'03f21db8c9187909d374b3f2d3440c1a166808b3e9aca073e767bbc272729b36',
    'app/data/neris/hazards-reference-1.5.1.json'=>'c33565f28eb252c5800e47bc810e35e1d18ad05780bc0809bc7ab582d0a662ac',
    'app/data/neris/hazsit-reference-1.5.1.json'=>'e14fea94582387f81c9ef9dd0a1727f9f2dc8e6ebc0a5f14208178888e67cf22',
    'app/data/neris/incident-types-1.5.1.json'=>'73242064495ec784f3859b0d29becbc7be5685cd434363ddeda132daddeabca6',
    'app/data/neris/location-reference-1.5.1.json'=>'947606fb695d415da7518084c67489996258cd4a96d35f0964ac26510611281e',
    'app/data/neris/location-use-reference-1.5.1.json'=>'16c697d159803ef03fd34a2981c692fae1810f80893cac3528bad254f3e8bfd4',
    'app/data/neris/medical-reference-1.5.1.json'=>'4fb4989afd1a6269e0dfe54e042e6e370a6c7385f5782658ae2c5591a606f129',
    'app/data/neris/payload-mapping-reference-1.5.1.json'=>'6bda1a22eecd07ba17720d4f718059b583d5f9f63ec58140c7f8765fb0a3ad4f',
    'app/data/neris/protection-reference-1.5.1.json'=>'453f779f618a29974ab6bb65725dbbc0e083e1520791195d9e95787ae05ddfa5',
    'app/data/neris/readiness-reference-1.5.1.json'=>'c0447582392e94bcc1b97993db44c595a0a59cc7eaa00e6256adfb89099b50a0',
    'app/data/neris/reporting-openapi-1.5.1.json'=>'7727e6e6f6031ed6ed3f2d5c8a09a746051cb55fbe7edaf3919a576226fa2b92',
    'app/data/neris/response-reference-1.5.1.json'=>'3e32fd1a81fb6ca46420187934e5b20790887c05ddc6cabfadaba622bc94987c',
    'app/data/neris/unit-medical-reference-1.5.1.json'=>'8fbae50aa7188062b90e1d305e0efb6938c994015c42ae194eac211d1eefd8ab',
    'public/assets/vendor/tinymce/tinymce.d.ts'=>'5fc4eaa02dba8b5dbe8d9e38a053b58cf918ace6613da7387d7752825f00eb0c',
    'public/assets/vendor/tinymce/skins/content/dark/content.min.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/dark/content.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/default/content.min.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/default/content.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/document/content.min.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/document/content.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/tinymce-5/content.min.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/tinymce-5/content.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/tinymce-5-dark/content.min.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/tinymce-5-dark/content.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/writer/content.min.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/content/writer/content.ts'=>'db5d6a7a9a093547cbf64338676ee5c72d5750b7b09a4601d50b5c3f1d854146',
    'public/assets/vendor/tinymce/skins/ui/oxide/content.inline.min.ts'=>'8e443d2d14682bc99f23c2ae1e39496acbbfadf98e610d0d70f66cbb043297bb',
    'public/assets/vendor/tinymce/skins/ui/oxide/content.inline.ts'=>'ea8416d2682bf257dabc99c2e54b2a2a27b0a404d798aaee0b0f9d17f5963592',
    'public/assets/vendor/tinymce/skins/ui/oxide/content.min.ts'=>'8e443d2d14682bc99f23c2ae1e39496acbbfadf98e610d0d70f66cbb043297bb',
    'public/assets/vendor/tinymce/skins/ui/oxide/content.ts'=>'ea8416d2682bf257dabc99c2e54b2a2a27b0a404d798aaee0b0f9d17f5963592',
    'public/assets/vendor/tinymce/skins/ui/oxide/skin.min.ts'=>'446c204833475c3d8458bdad8b7e12b1d418cc68956a2668b78addb764c5e9d9',
    'public/assets/vendor/tinymce/skins/ui/oxide/skin.shadowdom.min.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/oxide/skin.shadowdom.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/oxide/skin.ts'=>'ad00fa0af2c2be2181d94e3dc6a8b9fc7f7f55c07d6963968c360c85287ea11d',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/content.inline.min.ts'=>'8e443d2d14682bc99f23c2ae1e39496acbbfadf98e610d0d70f66cbb043297bb',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/content.inline.ts'=>'ea8416d2682bf257dabc99c2e54b2a2a27b0a404d798aaee0b0f9d17f5963592',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/content.min.ts'=>'aebabcf0da6feae4b4547c03c6532a06baf6868ad794e36170baf61f0ad0bc67',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/content.ts'=>'91356e5c4c599bc528d1e2814f124e6c9462ab12cce2722401afc053e0d8ff09',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/skin.min.ts'=>'446c204833475c3d8458bdad8b7e12b1d418cc68956a2668b78addb764c5e9d9',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/skin.shadowdom.min.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/skin.shadowdom.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/oxide-dark/skin.ts'=>'ad00fa0af2c2be2181d94e3dc6a8b9fc7f7f55c07d6963968c360c85287ea11d',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/content.inline.min.ts'=>'8e443d2d14682bc99f23c2ae1e39496acbbfadf98e610d0d70f66cbb043297bb',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/content.inline.ts'=>'ea8416d2682bf257dabc99c2e54b2a2a27b0a404d798aaee0b0f9d17f5963592',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/content.min.ts'=>'8e443d2d14682bc99f23c2ae1e39496acbbfadf98e610d0d70f66cbb043297bb',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/content.ts'=>'ea8416d2682bf257dabc99c2e54b2a2a27b0a404d798aaee0b0f9d17f5963592',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/skin.min.ts'=>'bff1e157d3bd0aac3dce65749220f6dc6962ae239feaa382ad203336aada165b',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/skin.shadowdom.min.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/skin.shadowdom.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5/skin.ts'=>'01ba40a61f84ae0240cf9b6f1093080098bda2e6d5f4414832d6b5904d6f464e',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/content.inline.min.ts'=>'8e443d2d14682bc99f23c2ae1e39496acbbfadf98e610d0d70f66cbb043297bb',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/content.inline.ts'=>'ea8416d2682bf257dabc99c2e54b2a2a27b0a404d798aaee0b0f9d17f5963592',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/content.min.ts'=>'aebabcf0da6feae4b4547c03c6532a06baf6868ad794e36170baf61f0ad0bc67',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/content.ts'=>'91356e5c4c599bc528d1e2814f124e6c9462ab12cce2722401afc053e0d8ff09',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/skin.min.ts'=>'bff1e157d3bd0aac3dce65749220f6dc6962ae239feaa382ad203336aada165b',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/skin.shadowdom.min.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/skin.shadowdom.ts'=>'517d6e2a4a88b5acaeaddb93e08a1107637e02306edd6b172120cd65ff4ee2fc',
    'public/assets/vendor/tinymce/skins/ui/tinymce-5-dark/skin.ts'=>'01ba40a61f84ae0240cf9b6f1093080098bda2e6d5f4414832d6b5904d6f464e',
];
// Initialize authentication without starting background jobs or loading a module page.
define('ROOT_PATH',__DIR__);
spl_autoload_register(static function(string $class):void{if(str_starts_with($class,'App\\')){$file=ROOT_PATH.'/app/'.str_replace('\\','/',substr($class,4)).'.php';if(is_file($file))require_once $file;}});
App\Core\Config::load();
header('Cache-Control: no-store');header('Content-Type: text/html; charset=UTF-8');header('X-Frame-Options: DENY');
if(!App\Core\Config::installed()){http_response_code(403);exit('Install OPSHUB before running cleanup.');}
App\Core\Session::start();
$real=App\Core\Auth::realUser();
if(!$real||!App\Core\Auth::isSystemAdmin((int)$real['id'])){http_response_code(403);exit('Sign in with a Site Administrator account in this browser, then reopen this page.');}
if(App\Core\TwoFactor::pending()){App\Core\Url::redirect('two-factor/challenge');}
if(App\Core\TwoFactor::enrollmentRequired($real)){App\Core\Url::redirect('account/two-factor/setup');}
if(!empty($real['must_change_password'])){App\Core\Url::redirect('account/password');}
$marker=ROOT_PATH.'/storage/cache/obsolete-source-cleanup-20261010.done';
$e=static fn(string $value):string=>htmlspecialchars($value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');
$message='';$completed=is_file($marker);$check=null;
try{
    if(($_SERVER['REQUEST_METHOD']??'GET')==='POST'){
        App\Core\Csrf::verify();
        if(($_POST['action']??'')!=='cleanup')throw new RuntimeException('Invalid cleanup action.');
        $result=OpshubObsoleteFileCleanup::run(ROOT_PATH,$manifest,$marker);$completed=true;
        $message='Cleanup complete. Deleted '.$result['deleted'].' obsolete files; '.$result['already_absent'].' were already absent. No database or operational data was changed.';
        try{if(!unlink(__FILE__))throw new RuntimeException('Self removal failed.');$message.=' The one-time cleanup script also removed itself.';}catch(Throwable){$message.=' Delete opshub-cleanup-once-20261010.php through FTP; the completion marker already prevents another run.';}
    }elseif(($_SERVER['REQUEST_METHOD']??'GET')!=='GET'){http_response_code(405);exit('Use GET or POST.');}
    if(!$completed)$check=OpshubObsoleteFileCleanup::inspect(ROOT_PATH,$manifest);
}catch(Throwable $error){http_response_code($error instanceof App\Core\HttpException?$error->status:422);$message=$error->getMessage();}
?><!doctype html><html lang="en"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>OPSHUB one-time cleanup</title><style>body{font:18px system-ui;max-width:850px;margin:3rem auto;padding:1rem;line-height:1.5}button{padding:.8rem;font:inherit}li{overflow-wrap:anywhere}</style><h1>OPSHUB one-time file cleanup</h1>
<?php if($message!==''):?><p><?=$e($message)?></p><?php endif;?>
<?php if($completed):?><p>This cleanup is complete and cannot run again. You may close this page. If the script remains on the server, remove it through FTP.</p>
<?php elseif($check):?><p>Checks only the 117 obsolete files from the recent cleanup updates. Configuration, uploads, readings, database records, minified editor scripts and license notices are retained.</p><p><?=count($check['files'])?> files ready to delete (<?=number_format($check['bytes']/1048576,2)?> MiB). <?=$check['missing']?> already absent.</p>
<?php if($check['blocked']):?><p>Cleanup is blocked. No files will be deleted until these items are resolved:</p><ul><?php foreach($check['blocked'] as $item):?><li><?=$e($item)?></li><?php endforeach;?></ul>
<?php else:?><form method="post"><?=App\Core\Csrf::field()?><input type="hidden" name="action" value="cleanup"><button type="submit">Delete obsolete files once</button></form><?php endif;?>
<?php endif;?></html>
