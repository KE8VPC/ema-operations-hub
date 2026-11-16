<?php
declare(strict_types=1);
namespace App\Core;
final class Appearance
{
    public const CUSTOM_CSS_KEY = 'appearance.site.custom_css';
    public const CUSTOM_CSS_MAX_BYTES = 16000;
    public const THEMES=[
        'crimson'=>['name'=>'Crimson','description'=>'Deep red navigation, burgundy actions and a light gray workspace.','nav'=>'#881337','accent'=>'#9f1239','canvas'=>'#f8f6f7'],
        'midnight'=>['name'=>'Midnight','description'=>'Dark charcoal workspace, light text and clear blue actions.','nav'=>'#101827','accent'=>'#2563eb','canvas'=>'#111827'],
        'indigo'=>['name'=>'Modern Indigo','description'=>'Indigo navigation, a pale workspace and softly rounded cards.','nav'=>'#4338ca','accent'=>'#4338ca','canvas'=>'#f5f5ff'],
        'classic'=>['name'=>'Classic Blue','description'=>'Familiar blue navigation and a clean, light workspace.','nav'=>'#0d6efd','accent'=>'#0d6efd','canvas'=>'#f8f9fa'],
        'slate'=>['name'=>'Slate & Teal','description'=>'Dark slate navigation, teal actions and softly rounded cards.','nav'=>'#172b4d','accent'=>'#006c75','canvas'=>'#f1f5f9'],
        'field'=>['name'=>'Field Green','description'=>'Deep green navigation with a calm, warm workspace.','nav'=>'#174b3a','accent'=>'#226645','canvas'=>'#f5f5ef'],
        'contrast'=>['name'=>'High Contrast','description'=>'Near-black navigation, strong borders and clear blue actions.','nav'=>'#111827','accent'=>'#174ea6','canvas'=>'#ffffff'],
    ];
    public const LAYOUTS=['sidebar'=>'Left navigation','top'=>'Top navigation'];

    public static function customCssSettings(): array
    {
        $stored = json_decode((string)Settings::get(self::CUSTOM_CSS_KEY, ''), true);
        return [
            'css' => is_string($stored['css'] ?? null) ? $stored['css'] : '',
            'enabled' => ($stored['enabled'] ?? false) === true,
        ];
    }

    public static function customCssValid(string $css): bool
    {
        if (strlen($css) > self::CUSTOM_CSS_MAX_BYTES || preg_match('//u', $css) !== 1
            || preg_match('/[\x00-\x08\x0B\x0E-\x1F\x7F]/', $css) || str_contains($css, '\\')) {
            return false;
        }
        // Ignore comments before checking resource-loading constructs.
        $source = preg_replace('~/\*.*?(?:\*/|\z)~s', '', $css);
        return $source !== null
            && !preg_match('/@(?!(?:media|supports|container|layer|keyframes)\b)/i', $source)
            && !preg_match('/(?:url|src|image|image-set)\s*\(/i', $source);
    }

    public static function activeCustomCss(): string
    {
        $settings = self::customCssSettings();
        return $settings['enabled'] && self::customCssValid($settings['css']) ? trim($settings['css']) : '';
    }

    public static function site():array
    {
        $theme=(string)Settings::get('appearance.site.theme','classic');$layout=(string)Settings::get('appearance.site.layout','sidebar');
        return ['theme'=>isset(self::THEMES[$theme])?$theme:'classic','layout'=>isset(self::LAYOUTS[$layout])?$layout:'sidebar'];
    }
    public static function resolve(int $organizationId):array
    {
        $result=self::site();if($organizationId<1)return $result;
        foreach(['theme'=>self::THEMES,'layout'=>self::LAYOUTS] as $key=>$allowed){$value=(string)Settings::get('appearance.agency.'.$organizationId.'.'.$key,'inherit');if(isset($allowed[$value]))$result[$key]=$value;}
        return $result;
    }
    public static function current():array
    {
        $user=Auth::user();$id=(int)($user['organization_id']??0);$appearance=self::resolve($id);
        $appearance['brand_name']=SiteIdentity::legacyLabel((string)Settings::get('appearance.site.brand_name',Config::get('app.name','Operations Hub')));
        $appearance['agency_name']='';$appearance['logo_url']=null;
        $show=(string)Settings::get('appearance.site.show_logo','1');
        if($id>0){$value=(string)Settings::get('appearance.agency.'.$id.'.show_logo','inherit');if(in_array($value,['0','1'],true))$show=$value;
            $q=Database::connection()->prepare('SELECT name,logo_file,logo_updated_at FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$organization=$q->fetch();
            if($organization){$appearance['agency_name']=$organization['name'];if($show==='1'&&!empty($organization['logo_file']))$appearance['logo_url']=Url::to('organization-logo?id='.$id.'&size=nav&v='.rawurlencode((string)$organization['logo_file']));}
        }
        if($show==='1'&&$appearance['logo_url']===null&&Settings::get('appearance.site.logo_file','')!=='')$appearance['logo_url']=Url::to('appearance/logo?size=nav&v='.rawurlencode((string)Settings::get('appearance.site.logo_file','')));
        return $appearance;
    }
    public static function uploadedLogo(?array $upload,string $directory):?array
    {
        if(!$upload||($upload['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE)return null;
        if(($upload['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||!is_uploaded_file((string)($upload['tmp_name']??'')))throw new HttpException(422,'The logo upload did not finish. Please choose the file again.');
        if((int)($upload['size']??0)<1||(int)$upload['size']>2097152)throw new HttpException(422,'Choose a logo no larger than 2 MB.');
        $mime=(new \finfo(FILEINFO_MIME_TYPE))->file((string)$upload['tmp_name']);$types=['image/png'=>'png','image/jpeg'=>'jpg','image/webp'=>'webp'];$image=@getimagesize((string)$upload['tmp_name']);
        if(!isset($types[$mime])||!$image||($image['mime']??'')!==$mime||$image[0]>4000||$image[1]>4000)throw new HttpException(422,'Choose a PNG, JPEG or WebP image no larger than 4,000 by 4,000 pixels.');
        if(!is_dir($directory)&&!mkdir($directory,0750,true)&&!is_dir($directory))throw new HttpException(422,'The logo folder could not be created. Ask the Site Administrator to check storage permissions.');
        $file=bin2hex(random_bytes(24)).'.'.$types[$mime];if(!move_uploaded_file((string)$upload['tmp_name'],$directory.'/'.$file))throw new HttpException(422,'The logo could not be saved.');
        return ['file'=>$file,'mime'=>$mime];
    }
}
