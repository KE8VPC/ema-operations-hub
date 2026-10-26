<?php
declare(strict_types=1);
namespace Modules\AgencySharing;
use App\Core\{AgencyModules,Audit,Auth,ConfigurationBackup,Csrf,Database,HttpException,ModuleRegistry,ParticipatingAgencies,Request,Session,SingleAgencyMode,Url,View};

final class LinkController
{
    /** There are intentionally no exchange endpoints, tokens, polling jobs or remote requests. */
    public const EXCHANGE_ENABLED=false;
    public function __construct()
    {
        ModuleRegistry::requireActive('agency-sharing');AgencyModules::requireForUser('agency-sharing');Auth::requirePermission('agency_sharing.manage');
        SingleAgencyMode::requireOrganization(SingleAgencyMode::organizationId());
        if(!ParticipatingAgencies::ready()||!ConfigurationBackup::exists(Database::connection(),'agency_peer_links'))throw new HttpException(409,'Apply the single-agency participation and optional link module updates first.');
    }
    public function index():void
    {
        $agencies=ParticipatingAgencies::directory();$q=Database::connection()->prepare('SELECT participating_agency_id,installation_url FROM agency_peer_links WHERE owner_organization_id=?');$q->execute([SingleAgencyMode::organizationId()]);$links=$q->fetchAll(\PDO::FETCH_KEY_PAIR);
        View::renderModule('agency-sharing','settings',compact('agencies','links'));
    }
    public static function validateUrl(string $raw):string
    {
        $url=rtrim(trim($raw),'/');$parts=parse_url($url);
        if(strlen($url)>500||!filter_var($url,FILTER_VALIDATE_URL)||!is_array($parts)||strtolower($parts['scheme']??'')!=='https'||empty($parts['host'])||isset($parts['user'])||isset($parts['pass'])||isset($parts['query'])||isset($parts['fragment']))throw new HttpException(422,'Enter the final HTTPS installation URL without credentials, query parameters or fragments.');
        return $url;
    }
    public function save():void
    {
        Csrf::verify();if(Request::input('enable_exchange')||Request::input('api_key')||Request::input('token'))throw new HttpException(422,'Data exchange and credential enrollment are not implemented. Do not enter credentials here.');
        $agency=(int)Request::input('participating_agency_id');$url=self::validateUrl((string)Request::input('installation_url'));$owner=SingleAgencyMode::organizationId();$pdo=Database::connection();
        $q=$pdo->prepare('SELECT id FROM participating_agencies WHERE id=? AND owner_organization_id=? AND is_active=1');$q->execute([$agency,$owner]);if(!$q->fetchColumn())throw new HttpException(422,'Choose an active manually entered participating agency.');
        $pdo->prepare('INSERT INTO agency_peer_links(owner_organization_id,participating_agency_id,installation_url,updated_by,created_at,updated_at) VALUES(?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE installation_url=VALUES(installation_url),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$owner,$agency,$url,(int)Auth::user()['id']]);
        Audit::log('agency_link.prepared','participating_agency',$agency,['exchange_enabled'=>false]);Session::flash('success','Installation link prepared. No connection was attempted and data exchange remains disabled.');Url::redirect('admin/agency-links');
    }
}
