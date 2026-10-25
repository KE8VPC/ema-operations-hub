<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\ModuleRegistry;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;
use App\Core\Settings;

final class AccessController
{
    private const ORGANIZATION_TYPES = ['Emergency Management','Fire Department','EMS','Combined Fire and EMS','Law Enforcement','Emergency Communications','Public Health','Public Works','Municipality','Hospital','School','Utility','Railroad','Regional Response Team','Nonprofit','Volunteer Organization','State Agency','Federal Agency','Private Partner','Other'];
    private const RESPONSE_SCOPES = ['local','multi_jurisdictional','countywide','regional','statewide','federal'];
    private const JURISDICTION_CLASSES = ['local_government','county_government','regional','state','federal','private','nonprofit','mutual_aid'];
    private const INCIDENT_VISIBILITIES = ['organization','participants','authorized'];
    private const FACILITY_TYPES = ['headquarters','fire_station','ems_station','combined_station','office','dispatch_center','hospital','urgent_care','shelter','warehouse','equipment_site','public_works','utility','partner_facility','temporary','other'];
    public function organizations(): void
    {
        Auth::requirePermission('organizations.manage');
        $sql="SELECT o.*,COUNT(DISTINCT uo.user_id) membership_count,COUNT(DISTINCT u.id) legacy_user_count,COUNT(DISTINCT f.id) facility_count,GROUP_CONCAT(DISTINCT c.name ORDER BY c.sort_order,c.name SEPARATOR ', ') capability_names,MAX(CASE WHEN rse.reporting_system='neris' THEN rse.external_entity_id END) neris_entity_id,MAX(CASE WHEN rse.reporting_system='neris' THEN rse.reporting_enabled ELSE 0 END) neris_reporting_enabled FROM organizations o LEFT JOIN user_organizations uo ON uo.organization_id=o.id AND uo.is_active=1 LEFT JOIN users u ON u.organization_id=o.id AND u.is_active=1 LEFT JOIN organization_facilities f ON f.organization_id=o.id AND f.is_active=1 LEFT JOIN organization_capability_assignments ca ON ca.organization_id=o.id LEFT JOIN organization_capabilities c ON c.id=ca.capability_id LEFT JOIN reporting_system_entities rse ON rse.organization_id=o.id";if(\App\Core\SingleAgencyMode::enabled())$sql.=' WHERE o.id='.(int)\App\Core\SingleAgencyMode::organizationId();$organizations=Database::connection()->query($sql.' GROUP BY o.id ORDER BY o.name')->fetchAll();
        View::render('admin/organizations', compact('organizations'));
    }

    public function deleteOrganization(): void
    {
        Auth::requirePermission('organizations.manage');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Only the Site Administrator can permanently delete organizations.');
        $organizationId=(int)Request::input('id');
        if(\App\Core\SingleAgencyMode::enabled()&&$organizationId!==\App\Core\SingleAgencyMode::organizationId())throw new HttpException(404,'This agency is outside the single-agency installation.');
        if(Request::isPost()){
            Csrf::verify();
            \App\Core\OrganizationDeletion::delete($organizationId,trim((string)Request::input('confirmation')));
            Session::flash('success','Organization permanently deleted.');Url::redirect('admin/organizations');
        }
        $preview=\App\Core\OrganizationDeletion::preview($organizationId);
        View::render('admin/organization-delete',$preview);
    }

    public function transferOrganization():void
    {
        Auth::requirePermission('organizations.manage');if(\App\Core\SingleAgencyMode::enabled())throw new HttpException(409,'Agency transfers are unavailable in a single-agency installation.');if(!Auth::isSystemAdmin())throw new HttpException(403,'Only Site Administrators transfer agency records.');
        $id=(int)Request::input('id');$destinationId=(int)Request::input('destination_id');$pdo=Database::connection();
        $q=$pdo->prepare('SELECT * FROM organizations WHERE id=?');$q->execute([$id]);$organization=$q->fetch();if(!$organization)throw new HttpException(404,'Agency not found.');
        if(Request::isPost()){
            Csrf::verify();$pending=Session::get('organization_transfer_preview');
            if(!is_array($pending)||($pending['expires']??0)<time()||($pending['user_id']??0)!==(int)Auth::user()['id']||($pending['source_id']??0)!==$id||($pending['destination_id']??0)!==$destinationId)throw new HttpException(409,'Preview this transfer again before applying it.');
            \App\Core\OrganizationTransfer::transfer($id,$destinationId,(string)Request::input('confirmation'),(string)Request::input('reason'),$pending['fingerprint']);Session::forget('organization_transfer_preview');
            Session::flash('success','Agency data transferred. The old agency is inactive. Moved Active911 connections and pager rules are paused; review them before re-enabling. Reporting drafts need new checks.');Url::redirect('admin/organizations/delete?id='.$id);
        }
        $q=$pdo->prepare('SELECT id,name FROM organizations WHERE id<>? AND is_active=1 ORDER BY name');$q->execute([$id]);$destinations=$q->fetchAll();
        $preview=$destinationId?\App\Core\OrganizationTransfer::preview($id,$destinationId):null;
        if($preview&&!$preview['errors'])Session::put('organization_transfer_preview',['source_id'=>$id,'destination_id'=>$destinationId,'user_id'=>(int)Auth::user()['id'],'expires'=>time()+600,'fingerprint'=>$preview['fingerprint']]);else Session::forget('organization_transfer_preview');
        View::render('admin/organization-transfer',compact('organization','destinations','destinationId','preview'));
    }

    public function organizationForm(): void
    {
        Auth::requirePermission('organizations.manage');
        $id = (int) Request::input('id');
        if($id&&\App\Core\SingleAgencyMode::enabled()&&$id!==\App\Core\SingleAgencyMode::organizationId())throw new HttpException(404,'This agency is outside the single-agency installation.');
        if(!$id&&!\App\Core\SingleAgencyMode::canCreateAgency())throw new HttpException(409,'This single-agency installation already has its agency. Edit that agency instead of creating another.');
        $organization = null; $selectedCapabilities = []; $primaryCapabilityId = 0; $facilities = []; $neris = null;
        $pdo = Database::connection();
        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM organizations WHERE id=?');
            $stmt->execute([$id]);
            $organization = $stmt->fetch();
            if (!$organization) throw new HttpException(404, 'Organization not found.');
            $stmt = $pdo->prepare('SELECT capability_id,is_primary FROM organization_capability_assignments WHERE organization_id=?');
            $stmt->execute([$id]);
            foreach ($stmt->fetchAll() as $assignment) { $selectedCapabilities[] = (int) $assignment['capability_id']; if ($assignment['is_primary']) $primaryCapabilityId = (int) $assignment['capability_id']; }
            $stmt = $pdo->prepare('SELECT * FROM organization_facilities WHERE organization_id=? ORDER BY is_primary DESC,is_active DESC,name');
            $stmt->execute([$id]); $facilities = $stmt->fetchAll();
            $stmt = $pdo->prepare("SELECT * FROM reporting_system_entities WHERE organization_id=? AND reporting_system='neris'");
            $stmt->execute([$id]); $neris = $stmt->fetch() ?: null;
        }
        $capabilities = $pdo->query('SELECT * FROM organization_capabilities ORDER BY is_active DESC,sort_order,name')->fetchAll();
        $types = self::ORGANIZATION_TYPES; $scopes = self::RESPONSE_SCOPES; $jurisdictionClasses = self::JURISDICTION_CLASSES; $incidentVisibilities = self::INCIDENT_VISIBILITIES;
        View::render('admin/organization-form', compact('organization','capabilities','selectedCapabilities','primaryCapabilityId','facilities','types','scopes','jurisdictionClasses','incidentVisibilities','neris'));
    }

    public function saveOrganization(): void
    {
        Auth::requirePermission('organizations.manage');
        Csrf::verify();
        $id = (int) Request::input('id');
        if($id&&\App\Core\SingleAgencyMode::enabled()&&$id!==\App\Core\SingleAgencyMode::organizationId())throw new HttpException(404,'This agency is outside the single-agency installation.');
        if($id&&\App\Core\SingleAgencyMode::enabled()&&!Request::input('is_active'))throw new HttpException(422,'The agency must remain active in a single-agency installation.');
        if(!$id&&\App\Core\SingleAgencyMode::enabled()&&\App\Core\SingleAgencyMode::canCreateAgency()&&!Request::input('is_active'))throw new HttpException(422,'The one agency in a single-agency installation must be active.');
        $name = trim((string) Request::input('name'));
        $type = trim((string) Request::input('type'));
        $abbreviation = trim((string) Request::input('abbreviation'));
        $scope = (string) Request::input('response_scope','local');
        $jurisdictionClass = (string) Request::input('jurisdiction_class','local_government');
        $notes = trim((string) Request::input('notes'));
        $external = Request::input('is_external') ? 1 : 0;
        $active = Request::input('is_active') ? 1 : 0;
        $contactName = trim((string) Request::input('contact_name')); $nonEmergencyPhone = trim((string) Request::input('non_emergency_phone')); $dispatchPhone = trim((string) Request::input('dispatch_phone')); $contactEmail = trim((string) Request::input('contact_email')); $website = trim((string) Request::input('website')); $mailingAddress = trim((string) Request::input('mailing_address')); $physicalAddress = trim((string) Request::input('physical_address')); $county = trim((string) Request::input('county')); $state = trim((string) Request::input('state'));
        $fireDepartmentId = trim((string) Request::input('fire_department_id')); $fireDepartmentState = strtoupper(trim((string) Request::input('fire_department_state','OH')));
        $canOwnIncidents = Request::input('can_own_incidents') ? 1 : 0; $canParticipate = Request::input('can_participate') ? 1 : 0; $allowsUserAccounts = Request::input('allows_user_accounts') ? 1 : 0; $defaultVisibility = (string) Request::input('default_incident_visibility','organization');
        $capabilityIds = array_values(array_unique(array_filter(array_map('intval',(array) Request::input('capabilities',[])))));
        $primaryCapabilityId = (int) Request::input('primary_capability_id');
        $nerisId = strtoupper(trim((string) Request::input('neris_entity_id')));
        $nerisType = trim((string) Request::input('neris_entity_type'));
        $nerisEnrollment = (string) Request::input('neris_enrollment_status','not_enrolled');
        $nerisEnabled = Request::input('neris_reporting_enabled') ? 1 : 0;
        $headquartersFips = trim((string) Request::input('neris_headquarters_fips'));
        $stateReportingId = trim((string) Request::input('state_reporting_id'));
        if (!$name || !in_array($type,self::ORGANIZATION_TYPES,true) || !in_array($scope,self::RESPONSE_SCOPES,true) || !in_array($jurisdictionClass,self::JURISDICTION_CLASSES,true) || !in_array($defaultVisibility,self::INCIDENT_VISIBILITIES,true) || mb_strlen($name)>150 || mb_strlen($abbreviation)>40 || mb_strlen($notes)>1000 || mb_strlen($contactName)>150 || mb_strlen($nonEmergencyPhone)>50 || mb_strlen($dispatchPhone)>50 || mb_strlen($contactEmail)>190 || mb_strlen($website)>255 || mb_strlen($mailingAddress)>500 || mb_strlen($physicalAddress)>500 || mb_strlen($county)>100 || mb_strlen($state)>40 || !$capabilityIds || !$primaryCapabilityId || !in_array($primaryCapabilityId,$capabilityIds,true)) throw new HttpException(422, 'Enter a valid organization, contact profile, primary classification, response scope, and at least one capability with a selected primary capability.');
        if ($contactEmail !== '' && !filter_var($contactEmail,FILTER_VALIDATE_EMAIL)) throw new HttpException(422,'Enter a valid organization contact email.');
        if ($website !== '' && !filter_var($website,FILTER_VALIDATE_URL)) throw new HttpException(422,'Enter a complete organization website URL, including https://.');
        if ($nerisId !== '' && !preg_match('/^[A-Z0-9]{10}$/', $nerisId)) throw new HttpException(422, 'A NERIS Entity ID must contain exactly 10 letters or numbers.');
        if (!in_array($nerisEnrollment,['not_enrolled','pending','enrolled','suspended','retired'],true) || mb_strlen($nerisType)>100 || mb_strlen($headquartersFips)>15 || mb_strlen($stateReportingId)>100) throw new HttpException(422,'Enter valid NERIS reporting details.');
        if ($nerisEnabled && ($nerisId === '' || $nerisEnrollment !== 'enrolled')) throw new HttpException(422,'NERIS reporting can only be marked enabled after an official Entity ID is entered and enrollment is confirmed.');
        $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
        if (!$slug) throw new HttpException(422, 'The organization name must contain letters or numbers.');
        $pdo = Database::connection();
        $marks = implode(',',array_fill(0,count($capabilityIds),'?'));
        $valid = $pdo->prepare("SELECT c.id,c.slug FROM organization_capabilities c WHERE c.id IN ($marks) AND (c.is_active=1 OR EXISTS(SELECT 1 FROM organization_capability_assignments a WHERE a.capability_id=c.id AND a.organization_id=?))"); $valid->execute([...$capabilityIds,$id]);
        $validCapabilities=$valid->fetchAll();
        if (count($validCapabilities) !== count($capabilityIds)) throw new HttpException(422,'One or more selected capabilities are invalid or inactive.');
        $fireService=in_array($type,['Fire Department','Combined Fire and EMS'],true)||in_array('fire-suppression',array_column($validCapabilities,'slug'),true);
        if($fireDepartmentId!==''){
            if(!$fireService)throw new HttpException(422,'An FDID can only be assigned to an organization classified for fire suppression.');
            if(!preg_match('/^[0-9]{5}$/',$fireDepartmentId)||!preg_match('/^[A-Z]{2}$/',$fireDepartmentState))throw new HttpException(422,'Enter the two-letter state code and the five-digit state-issued FDID.');
            $fdidDuplicate=$pdo->prepare('SELECT id FROM organizations WHERE fire_department_state=? AND fire_department_id=? AND id<>?');$fdidDuplicate->execute([$fireDepartmentState,$fireDepartmentId,$id]);
            if($fdidDuplicate->fetchColumn())throw new HttpException(409,'Another organization already uses that state and FDID combination.');
        }else{$fireDepartmentState='';}
        $duplicate = $pdo->prepare('SELECT id FROM organizations WHERE slug=? AND id<>?');
        $duplicate->execute([$slug, $id]);
        if ($duplicate->fetchColumn()) throw new HttpException(409, 'Another organization already uses that name or URL key.');
        $singleAgencyFirstSetupAdminId=0;
        $pdo->beginTransaction();
        try {
            if(!$id&&Auth::isSystemAdmin()&&!\App\Core\AgencyPreview::active()){
                $modeLock=$pdo->prepare("SELECT setting_value FROM app_settings WHERE setting_key='installation.mode' FOR UPDATE");$modeLock->execute();
                if($modeLock->fetchColumn()==='single_agency'){
                    $existingAgency=$pdo->query('SELECT id FROM organizations ORDER BY id LIMIT 1 FOR UPDATE')->fetchColumn();
                    if($existingAgency)throw new HttpException(409,'This single-agency installation already has its agency. Edit that agency instead of creating another.');
                    $singleAgencyFirstSetupAdminId=(int)(Auth::realUser()['id']??0);
                }
            }
            if ($id) {
                $exists=$pdo->prepare('SELECT id FROM organizations WHERE id=? FOR UPDATE');$exists->execute([$id]);if(!$exists->fetchColumn())throw new HttpException(404,'Organization not found.');
                $pdo->prepare('UPDATE organizations SET name=?,abbreviation=?,slug=?,type=?,response_scope=?,jurisdiction_class=?,is_external=?,notes=?,contact_name=?,non_emergency_phone=?,dispatch_phone=?,contact_email=?,website=?,mailing_address=?,physical_address=?,county=?,state=?,fire_department_state=?,fire_department_id=?,can_own_incidents=?,can_participate=?,allows_user_accounts=?,default_incident_visibility=?,is_active=?,updated_at=NOW() WHERE id=?')->execute([$name,$abbreviation?:null,$slug,$type,$scope,$jurisdictionClass,$external,$notes?:null,$contactName?:null,$nonEmergencyPhone?:null,$dispatchPhone?:null,$contactEmail?:null,$website?:null,$mailingAddress?:null,$physicalAddress?:null,$county?:null,$state?:null,$fireDepartmentState?:null,$fireDepartmentId?:null,$canOwnIncidents,$canParticipate,$allowsUserAccounts,$defaultVisibility,$active,$id]);
            } else {
                $pdo->prepare('INSERT INTO organizations(name,abbreviation,slug,type,response_scope,jurisdiction_class,is_external,notes,contact_name,non_emergency_phone,dispatch_phone,contact_email,website,mailing_address,physical_address,county,state,fire_department_state,fire_department_id,can_own_incidents,can_participate,allows_user_accounts,default_incident_visibility,is_active,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$name,$abbreviation?:null,$slug,$type,$scope,$jurisdictionClass,$external,$notes?:null,$contactName?:null,$nonEmergencyPhone?:null,$dispatchPhone?:null,$contactEmail?:null,$website?:null,$mailingAddress?:null,$physicalAddress?:null,$county?:null,$state?:null,$fireDepartmentState?:null,$fireDepartmentId?:null,$canOwnIncidents,$canParticipate,$allowsUserAccounts,$defaultVisibility,$active]);
                $id=(int)$pdo->lastInsertId();
            }
            $pdo->prepare('DELETE FROM organization_capability_assignments WHERE organization_id=?')->execute([$id]);
            $insert=$pdo->prepare('INSERT INTO organization_capability_assignments(organization_id,capability_id,is_primary,created_by,created_at) VALUES(?,?,?,?,NOW())');
            foreach($capabilityIds as $capabilityId)$insert->execute([$id,$capabilityId,$capabilityId===$primaryCapabilityId?1:0,(int)Auth::user()['id']]);
            if($singleAgencyFirstSetupAdminId>0){
                $roleQuery=$pdo->query("SELECT id FROM roles WHERE slug='agency-admin' LIMIT 1");$agencyAdminRole=(int)$roleQuery->fetchColumn();
                if(!$agencyAdminRole)throw new HttpException(409,'The Agency Administrator role is unavailable. Apply all required updates, then try again.');
                $pdo->prepare("INSERT INTO user_organizations(user_id,organization_id,membership_role,is_primary,is_active,can_view_incidents,can_create_incidents,can_update_incidents,can_view_restricted,can_manage_users,created_by,updated_by,created_at,updated_at) VALUES(?,?,'primary',1,1,1,1,1,1,1,?,?,NOW(),NOW())")->execute([$singleAgencyFirstSetupAdminId,$id,$singleAgencyFirstSetupAdminId,$singleAgencyFirstSetupAdminId]);
                $pdo->prepare('INSERT INTO agency_user_roles(user_id,organization_id,role_id,updated_by,updated_at) VALUES(?,?,?,?,NOW())')->execute([$singleAgencyFirstSetupAdminId,$id,$agencyAdminRole,$singleAgencyFirstSetupAdminId]);
                Settings::set(\App\Core\SiteDefaultAgency::KEY,(string)$id,$singleAgencyFirstSetupAdminId);
            }
            if (isset(\App\Core\ModuleRegistry::enabled()['neris-reporting'])) {
            if ($nerisId !== '' || $nerisType !== '' || $nerisEnrollment !== 'not_enrolled' || $headquartersFips !== '' || $stateReportingId !== '') {
                $pdo->prepare("INSERT INTO reporting_system_entities(organization_id,reporting_system,external_entity_id,external_entity_type,reporting_enabled,enrollment_status,integration_status,headquarters_fips,state_reporting_id,created_by,updated_by,created_at,updated_at) VALUES(?,'neris',?,?,?,?,? ,?,?,?, ?,NOW(),NOW()) ON DUPLICATE KEY UPDATE external_entity_id=VALUES(external_entity_id),external_entity_type=VALUES(external_entity_type),reporting_enabled=VALUES(reporting_enabled),enrollment_status=VALUES(enrollment_status),headquarters_fips=VALUES(headquarters_fips),state_reporting_id=VALUES(state_reporting_id),updated_by=VALUES(updated_by),updated_at=NOW()")->execute([$id,$nerisId?:null,$nerisType?:null,$nerisEnabled,$nerisEnrollment,'not_configured',$headquartersFips?:null,$stateReportingId?:null,(int)Auth::user()['id'],(int)Auth::user()['id']]);
            } else {
                $pdo->prepare("UPDATE reporting_system_entities SET external_entity_id=NULL,external_entity_type=NULL,reporting_enabled=0,enrollment_status='not_enrolled',headquarters_fips=NULL,state_reporting_id=NULL,updated_by=?,updated_at=NOW() WHERE organization_id=? AND reporting_system='neris'")->execute([(int)Auth::user()['id'],$id]);
            }
            } // Disabled NERIS module preserves its stored reporting identity.
            $pdo->commit();
        } catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        if($singleAgencyFirstSetupAdminId>0){Auth::refresh();Audit::log('admin.single_install_agency_admin_enrolled','organization',$id,['user_id'=>$singleAgencyFirstSetupAdminId,'installation_mode'=>'single_agency']);}
        Audit::log('admin.organization_saved', 'organization', $id, ['fire_department_id_configured'=>$fireDepartmentId!=='']);
        Session::flash('success', 'Organization saved.');
        Url::redirect('admin/organizations/form?id='.$id);
    }

    public function facilityForm(): void
    {
        Auth::requirePermission('organizations.manage'); $pdo=Database::connection(); $id=(int)Request::input('id'); $organizationId=(int)Request::input('organization_id'); $facility=null; $nerisFacility=null;
        if($id){$stmt=$pdo->prepare('SELECT * FROM organization_facilities WHERE id=?');$stmt->execute([$id]);$facility=$stmt->fetch();if(!$facility)throw new HttpException(404,'Facility not found.');$organizationId=(int)$facility['organization_id'];\App\Core\SingleAgencyMode::requireOrganization($organizationId);$stmt=$pdo->prepare("SELECT * FROM reporting_system_facilities WHERE facility_id=? AND reporting_system='neris'");$stmt->execute([$id]);$nerisFacility=$stmt->fetch()?:null;}
        \App\Core\SingleAgencyMode::requireOrganization($organizationId);$stmt=$pdo->prepare('SELECT id,name FROM organizations WHERE id=?');$stmt->execute([$organizationId]);$organization=$stmt->fetch();if(!$organization)throw new HttpException(404,'Organization not found.');
        $facilityTypes=self::FACILITY_TYPES;View::render('admin/organization-facility-form',compact('organization','facility','facilityTypes','nerisFacility'));
    }

    public function saveBranding(): void
    {
        Auth::requirePermission('organizations.manage');Csrf::verify();$id=(int)Request::input('organization_id');\App\Core\SingleAgencyMode::requireOrganization($id);
        $header=trim((string)Request::input('report_header_text'));$footer=trim((string)Request::input('report_footer_text'));
        if(!$id||mb_strlen($header)>500||mb_strlen($footer)>500)throw new HttpException(422,'Enter valid organization branding text.');
        $pdo=Database::connection();$stmt=$pdo->prepare('SELECT logo_file FROM organizations WHERE id=?');$stmt->execute([$id]);$organization=$stmt->fetch();if(!$organization)throw new HttpException(404,'Organization not found.');
        $newFile=null;$newMime=null;
        if(isset($_FILES['logo'])&&($_FILES['logo']['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE){
            $upload=$_FILES['logo'];if(($upload['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||!is_uploaded_file((string)$upload['tmp_name']))throw new HttpException(422,'The logo upload did not complete successfully.');
            if((int)$upload['size']<1||(int)$upload['size']>2097152)throw new HttpException(422,'Organization logos must be no larger than 2 MB.');
            $finfo=new \finfo(FILEINFO_MIME_TYPE);$mime=(string)$finfo->file((string)$upload['tmp_name']);$extensions=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
            if(!isset($extensions[$mime]))throw new HttpException(422,'Upload a JPEG, PNG, or WebP logo.');
            $image=@getimagesize((string)$upload['tmp_name']);if(!$image||($image['mime']??'')!==$mime||$image[0]<1||$image[1]<1||$image[0]>4000||$image[1]>4000)throw new HttpException(422,'The logo image is invalid or exceeds 4,000 by 4,000 pixels.');
            $directory=ROOT_PATH.'/storage/uploads/organization-logos';if(!is_dir($directory)&&!mkdir($directory,0750,true)&&!is_dir($directory))throw new \RuntimeException('The organization logo directory could not be created.');
            $newFile=bin2hex(random_bytes(24)).'.'.$extensions[$mime];$target=$directory.'/'.$newFile;if(!move_uploaded_file((string)$upload['tmp_name'],$target))throw new \RuntimeException('The organization logo could not be stored.');$newMime=$mime;
        }
        try{
            if($newFile)$pdo->prepare('UPDATE organizations SET logo_file=?,logo_mime=?,logo_updated_at=NOW(),report_header_text=?,report_footer_text=?,updated_at=NOW() WHERE id=?')->execute([$newFile,$newMime,$header?:null,$footer?:null,$id]);
            else $pdo->prepare('UPDATE organizations SET report_header_text=?,report_footer_text=?,updated_at=NOW() WHERE id=?')->execute([$header?:null,$footer?:null,$id]);
        }catch(\Throwable $error){if($newFile&&is_file(ROOT_PATH.'/storage/uploads/organization-logos/'.$newFile))@unlink(ROOT_PATH.'/storage/uploads/organization-logos/'.$newFile);throw$error;}
        if($newFile&&!empty($organization['logo_file'])){$old=ROOT_PATH.'/storage/uploads/organization-logos/'.basename((string)$organization['logo_file']);if(is_file($old))@unlink($old);}
        Audit::log('admin.organization_branding_saved','organization',$id,['logo_replaced'=>(bool)$newFile]);Session::flash('success','Organization branding saved.');Url::redirect('admin/organizations/form?id='.$id);
    }

    public function removeLogo(): void
    {
        Auth::requirePermission('organizations.manage');Csrf::verify();$id=(int)Request::input('organization_id');\App\Core\SingleAgencyMode::requireOrganization($id);$pdo=Database::connection();$stmt=$pdo->prepare('SELECT logo_file FROM organizations WHERE id=?');$stmt->execute([$id]);$file=$stmt->fetchColumn();if($file===false)throw new HttpException(404,'Organization not found.');
        $pdo->prepare('UPDATE organizations SET logo_file=NULL,logo_mime=NULL,logo_updated_at=NOW(),updated_at=NOW() WHERE id=?')->execute([$id]);if($file){$path=ROOT_PATH.'/storage/uploads/organization-logos/'.basename((string)$file);if(is_file($path))@unlink($path);}Audit::log('admin.organization_logo_removed','organization',$id);Session::flash('success','Organization logo removed.');Url::redirect('admin/organizations/form?id='.$id);
    }

    public function organizationLogo(): void
    {
        $id=(int)Request::input('id');\App\Core\SingleAgencyMode::requireOrganization($id);$stmt=Database::connection()->prepare('SELECT logo_file,logo_mime FROM organizations WHERE id=? AND is_active=1');$stmt->execute([$id]);$organization=$stmt->fetch();if(!$organization||!$organization['logo_file'])throw new HttpException(404,'Organization logo not found.');
        $publicId=(int)Settings::get('public_home.organization_id','0');$public=Settings::get('public_home.show_logo','0')==='1'&&$id===$publicId;if(!Auth::check()&&!$public)throw new HttpException(404,'Organization logo not found.');
        $file=basename((string)$organization['logo_file']);$path=ROOT_PATH.'/storage/uploads/organization-logos/'.$file;$real=realpath($path);$root=realpath(ROOT_PATH.'/storage/uploads/organization-logos');if(!$real||!$root||dirname($real)!==$root||!is_file($real))throw new HttpException(404,'Organization logo file not found.');
        $allowed=['jpg'=>'image/jpeg','png'=>'image/png','webp'=>'image/webp'];$extension=strtolower(pathinfo($file,PATHINFO_EXTENSION));if(!isset($allowed[$extension])||$allowed[$extension]!==$organization['logo_mime'])throw new HttpException(404,'Organization logo file not found.');$size=filesize($real);if(!is_int($size)||$size<1)throw new HttpException(404,'Organization logo file not found.');
        \App\Core\LogoImage::serve($real,$allowed[$extension],(string)Request::input('size','report'),$public);exit;
    }

    public function saveFacility(): void
    {
        Auth::requirePermission('organizations.manage');Csrf::verify();$pdo=Database::connection();$id=(int)Request::input('id');$organizationId=(int)Request::input('organization_id');$name=trim((string)Request::input('name'));$type=(string)Request::input('facility_type');
        $stationNumber=trim((string)Request::input('station_number'));$address1=trim((string)Request::input('address_line1'));$address2=trim((string)Request::input('address_line2'));$city=trim((string)Request::input('city'));$state=trim((string)Request::input('state'));$postal=trim((string)Request::input('postal_code'));$county=trim((string)Request::input('county'));$phone=trim((string)Request::input('phone'));$notes=trim((string)Request::input('notes'));$visibility=(string)Request::input('map_visibility','authorized');
        $latitude=$this->coordinate(Request::input('latitude'),-90,90);$longitude=$this->coordinate(Request::input('longitude'),-180,180);if(($latitude===null)!==($longitude===null))throw new HttpException(422,'Enter both latitude and longitude, or leave both blank.');
        $nerisStationId=trim((string)Request::input('neris_station_id'));if(mb_strlen($nerisStationId)>100)throw new HttpException(422,'The NERIS Station ID is too long.');
        if(!$organizationId||$name===''||mb_strlen($name)>150||mb_strlen($stationNumber)>50||!in_array($type,self::FACILITY_TYPES,true)||!in_array($visibility,['authorized','organization','public','hidden'],true)||mb_strlen($address1)>190||mb_strlen($address2)>190||mb_strlen($city)>100||mb_strlen($state)>40||mb_strlen($postal)>20||mb_strlen($county)>100||mb_strlen($phone)>50||mb_strlen($notes)>1000)throw new HttpException(422,'Enter valid facility details within the field limits.');
        \App\Core\SingleAgencyMode::requireOrganization($organizationId);$org=$pdo->prepare('SELECT id FROM organizations WHERE id=?');$org->execute([$organizationId]);if(!$org->fetchColumn())throw new HttpException(404,'Organization not found.');$primary=Request::input('is_primary')?1:0;$active=Request::input('is_active')?1:0;$values=[$organizationId,$name,$stationNumber?:null,$type,$address1?:null,$address2?:null,$city?:null,$state?:null,$postal?:null,$county?:null,$latitude,$longitude,$phone?:null,$primary,$visibility,$active,$notes?:null,(int)Auth::user()['id']];
        $pdo->beginTransaction();try{if($primary)$pdo->prepare('UPDATE organization_facilities SET is_primary=0,updated_at=NOW() WHERE organization_id=?')->execute([$organizationId]);if($id){$existing=$pdo->prepare('SELECT organization_id FROM organization_facilities WHERE id=? FOR UPDATE');$existing->execute([$id]);if((int)$existing->fetchColumn()!==$organizationId)throw new HttpException(404,'Facility not found.');$pdo->prepare('UPDATE organization_facilities SET organization_id=?,name=?,station_number=?,facility_type=?,address_line1=?,address_line2=?,city=?,state=?,postal_code=?,county=?,latitude=?,longitude=?,phone=?,is_primary=?,map_visibility=?,is_active=?,notes=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([...$values,$id]);}else{$pdo->prepare('INSERT INTO organization_facilities(organization_id,name,station_number,facility_type,address_line1,address_line2,city,state,postal_code,county,latitude,longitude,phone,is_primary,map_visibility,is_active,notes,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([...$values,(int)Auth::user()['id']]);$id=(int)$pdo->lastInsertId();}if($nerisStationId!==''){$pdo->prepare("INSERT INTO reporting_system_facilities(facility_id,reporting_system,external_facility_id,sync_status,created_by,updated_by,created_at,updated_at) VALUES(?,'neris',?,'not_synced',?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE external_facility_id=VALUES(external_facility_id),updated_by=VALUES(updated_by),updated_at=NOW()")->execute([$id,$nerisStationId,(int)Auth::user()['id'],(int)Auth::user()['id']]);}else{$pdo->prepare("DELETE FROM reporting_system_facilities WHERE facility_id=? AND reporting_system='neris' AND sync_status='not_synced' AND last_synced_at IS NULL")->execute([$id]);}$pdo->commit();}catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw$error;}
        Audit::log('admin.organization_facility_saved','organization_facility',$id,['organization_id'=>$organizationId]);Session::flash('success','Organization facility saved.');Url::redirect('admin/organizations/form?id='.$organizationId);
    }

    public function deleteFacility(): void
    {
        Auth::requirePermission('organizations.manage');Csrf::verify();$id=(int)Request::input('id');$pdo=Database::connection();$stmt=$pdo->prepare('SELECT organization_id,name FROM organization_facilities WHERE id=?');$stmt->execute([$id]);$facility=$stmt->fetch();if(!$facility)throw new HttpException(404,'Facility not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$facility['organization_id']);$pdo->prepare('DELETE FROM organization_facilities WHERE id=?')->execute([$id]);Audit::log('admin.organization_facility_deleted','organization_facility',$id,['organization_id'=>(int)$facility['organization_id'],'name'=>$facility['name']]);Session::flash('success','Organization facility deleted.');Url::redirect('admin/organizations/form?id='.$facility['organization_id']);
    }

    public function capabilities(): void
    {
        Auth::requirePermission('organizations.manage');$capabilities=Database::connection()->query('SELECT c.*,COUNT(a.organization_id) organization_count FROM organization_capabilities c LEFT JOIN organization_capability_assignments a ON a.capability_id=c.id GROUP BY c.id ORDER BY c.sort_order,c.name')->fetchAll();View::render('admin/organization-capabilities',compact('capabilities'));
    }

    public function deleteCapability(): void
    {
        $preview=\App\Core\CapabilityRemoval::preview((int)Request::input('id'));
        View::render('admin/capability-delete',compact('preview'));
    }

    public function saveCapability(): void
    {
        Auth::requirePermission('organizations.manage');Csrf::verify();$id=(int)Request::input('id');$action=(string)Request::input('action','create');if(!in_array($action,['create','update','delete'],true))throw new HttpException(422,'Invalid capability action.');$pdo=Database::connection();if($action==='delete'){\App\Core\CapabilityRemoval::remove($id,(int)Request::input('replacement_id'),(string)Request::input('confirmation'),(string)Request::input('reason'));Session::flash('success','Capability deleted. Agency assignments moved to the selected replacement, if any.');Url::redirect('admin/organization-capabilities');}
        $name=trim((string)Request::input('name'));$color=(string)Request::input('color');if($name===''||mb_strlen($name)>100||!preg_match('/^#[0-9a-fA-F]{6}$/',$color))throw new HttpException(422,'Enter a valid capability name and color.');$slug=strtolower(trim((string)preg_replace('/[^a-zA-Z0-9]+/','-',$name),'-'));if($slug==='')throw new HttpException(422,'Capability name must contain letters or numbers.');$duplicate=$pdo->prepare('SELECT id FROM organization_capabilities WHERE (LOWER(name)=LOWER(?) OR slug=?) AND id<>?');$duplicate->execute([$name,$slug,$id]);if($duplicate->fetchColumn())throw new HttpException(409,'That capability already exists.');$active=Request::input('is_active')?1:0;if($action==='create'){$pdo->prepare('INSERT INTO organization_capabilities(name,slug,color,is_active,sort_order) VALUES(?,?,?,?,999)')->execute([$name,$slug,strtolower($color),1]);$id=(int)$pdo->lastInsertId();}else{$pdo->prepare('UPDATE organization_capabilities SET name=?,slug=?,color=?,is_active=? WHERE id=?')->execute([$name,$slug,strtolower($color),$active,$id]);}Audit::log('admin.organization_capability_saved','organization_capability',$id);Session::flash('success','Organization capability saved.');Url::redirect('admin/organization-capabilities');
    }

    private function coordinate(mixed $value,float $minimum,float $maximum): ?string
    {
        $value=trim((string)$value);if($value==='')return null;if(!is_numeric($value)||(float)$value<$minimum||(float)$value>$maximum)throw new HttpException(422,'Enter valid map coordinates.');return number_format((float)$value,7,'.','');
    }

    public function relationships(): void
    {
        \App\Core\RelationshipDeletion::requireManagement();
        $pdo = Database::connection();
        $ownerIds = Auth::isSystemAdmin() ? [] : AgencyScope::organizationIds(null, 'update');
        $where = '1=1';
        $args = [];
        if (!Auth::isSystemAdmin()) {
            if (!$ownerIds) $where = '1=0';
            else { $marks = implode(',', array_fill(0, count($ownerIds), '?')); $where = "ar.owner_organization_id IN ($marks)"; $args = $ownerIds; }
        }
        $stmt = $pdo->prepare("SELECT ar.*,owner.name owner_name,partner.name partner_name,u.name updated_by_name FROM agency_relationships ar JOIN organizations owner ON owner.id=ar.owner_organization_id JOIN organizations partner ON partner.id=ar.partner_organization_id LEFT JOIN users u ON u.id=ar.updated_by WHERE $where ORDER BY owner.name,partner.name");
        $stmt->execute($args);
        $relationships = $stmt->fetchAll();
        $organizations = $pdo->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();
        $owners = Auth::isSystemAdmin() ? $organizations : array_values(array_filter($organizations, fn($organization) => in_array((int) $organization['id'], $ownerIds, true)));
        $relationship = null;
        $id = (int) Request::input('id');
        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM agency_relationships WHERE id=?');
            $stmt->execute([$id]);
            $relationship = $stmt->fetch();
            if (!$relationship || !Auth::isSystemAdmin() && !in_array((int) $relationship['owner_organization_id'], $ownerIds, true)) throw new HttpException(404, 'Agency relationship not found.');
        }
        View::render('admin/agency-relationships', compact('relationships', 'relationship', 'organizations', 'owners'));
    }

    public function saveRelationship(): void
    {
        \App\Core\RelationshipDeletion::requireManagement();
        Csrf::verify();
        $id = (int) Request::input('id');
        $ownerId = (int) Request::input('owner_organization_id');
        $partnerId = (int) Request::input('partner_organization_id');
        $type = (string) Request::input('relationship_type', 'partner');
        $level = (string) Request::input('default_access_level', 'view');
        $notes = trim((string) Request::input('notes'));
        $types = ['partner', 'mutual_aid', 'automatic_aid', 'support', 'oversight', 'other'];
        $levels = ['view', 'participate', 'collaborate'];
        if (!$ownerId || !$partnerId || $ownerId === $partnerId || !in_array($type, $types, true) || !in_array($level, $levels, true) || mb_strlen($notes) > 500) throw new HttpException(422, 'Select two different agencies and valid relationship settings.');
        if (!AgencyScope::ownsOrganization($ownerId, 'update')) throw new HttpException(403, 'You cannot configure sharing for that owning agency.');
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM organizations WHERE id IN (?,?) AND is_active=1');
        $stmt->execute([$ownerId, $partnerId]);
        if ((int) $stmt->fetchColumn() !== 2) throw new HttpException(422, 'Both agencies must be active.');
        $startsAt = $this->date('starts_at');
        $endsAt = $this->date('ends_at');
        if ($startsAt && $endsAt && strtotime($endsAt) <= strtotime($startsAt)) throw new HttpException(422, 'The relationship end must be after its start.');
        $values = [$ownerId, $partnerId, $type, $level, Request::input('automatic_share') ? 1 : 0, Request::input('participant_grants_access') ? 1 : 0, Request::input('allows_restricted') ? 1 : 0, Request::input('is_active') ? 1 : 0, $startsAt, $endsAt, $notes, Auth::user()['id']];
        $pdo->beginTransaction();
        try {
            if ($id) {
                $existing = $pdo->prepare('SELECT owner_organization_id FROM agency_relationships WHERE id=?');
                $existing->execute([$id]);
                $existingOwner = $existing->fetchColumn();
                if (!$existingOwner || !AgencyScope::ownsOrganization((int) $existingOwner, 'update')) throw new HttpException(404, 'Agency relationship not found.');
                $duplicate = $pdo->prepare('SELECT id FROM agency_relationships WHERE owner_organization_id=? AND partner_organization_id=? AND id<>?');
                $duplicate->execute([$ownerId, $partnerId, $id]);
                if ($duplicate->fetchColumn()) throw new HttpException(409, 'That directional agency relationship already exists. Edit the existing entry instead.');
                $pdo->prepare('UPDATE agency_relationships SET owner_organization_id=?,partner_organization_id=?,relationship_type=?,default_access_level=?,automatic_share=?,participant_grants_access=?,allows_restricted=?,is_active=?,starts_at=?,ends_at=?,notes=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([...$values, $id]);
            } else {
                $pdo->prepare('INSERT INTO agency_relationships(owner_organization_id,partner_organization_id,relationship_type,default_access_level,automatic_share,participant_grants_access,allows_restricted,is_active,starts_at,ends_at,notes,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE id=LAST_INSERT_ID(id),relationship_type=VALUES(relationship_type),default_access_level=VALUES(default_access_level),automatic_share=VALUES(automatic_share),participant_grants_access=VALUES(participant_grants_access),allows_restricted=VALUES(allows_restricted),is_active=VALUES(is_active),starts_at=VALUES(starts_at),ends_at=VALUES(ends_at),notes=VALUES(notes),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([...$values, Auth::user()['id']]);
                $id = (int) $pdo->lastInsertId();
            }
            if (Request::input('create_reciprocal')) {
                if (!AgencyScope::ownsOrganization($partnerId, 'update')) throw new HttpException(403, 'You cannot create a reciprocal rule without management authority for the partner agency.');
                $pdo->prepare('INSERT INTO agency_relationships(owner_organization_id,partner_organization_id,relationship_type,default_access_level,automatic_share,participant_grants_access,allows_restricted,is_active,starts_at,ends_at,notes,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE relationship_type=VALUES(relationship_type),default_access_level=VALUES(default_access_level),automatic_share=VALUES(automatic_share),participant_grants_access=VALUES(participant_grants_access),allows_restricted=VALUES(allows_restricted),is_active=VALUES(is_active),starts_at=VALUES(starts_at),ends_at=VALUES(ends_at),notes=VALUES(notes),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$partnerId, $ownerId, $type, $level, $values[4], $values[5], $values[6], $values[7], $startsAt, $endsAt, $notes, Auth::user()['id'], Auth::user()['id']]);
            }
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('agency.relationship_saved', 'agency_relationship', $id ?: null, ['owner_organization_id' => $ownerId, 'partner_organization_id' => $partnerId, 'reciprocal' => (bool) Request::input('create_reciprocal')]);
        Session::flash('success', 'Agency relationship saved.');
        Url::redirect('admin/agency-relationships');
    }

    public function deleteRelationship():void
    {
        \App\Core\RelationshipDeletion::requireManagement();
        if(Request::isPost()){Csrf::verify();\App\Core\RelationshipDeletion::delete((int)Request::input('id'),trim((string)Request::input('confirmation')),(string)Request::input('existing_access'));Session::flash('success','Sharing relationship permanently deleted.');Url::redirect('admin/agency-relationships');}
        $preview=\App\Core\RelationshipDeletion::preview((int)Request::input('id'));View::render('admin/relationship-delete',$preview);
    }

    private function date(string $key): ?string
    {
        $value = trim((string) Request::input($key));
        if ($value === '') return null;
        $time = strtotime($value);
        if (!$time) throw new HttpException(422, 'Enter valid relationship start and end dates.');
        return date('Y-m-d H:i:s', $time);
    }

    public function roles(): void
    {
        Auth::requirePermission('roles.manage');
        $roles = Database::connection()->query('SELECT r.*,COUNT(DISTINCT ur.user_id) user_count,COUNT(DISTINCT rp.permission_id) permission_count FROM roles r LEFT JOIN user_roles ur ON ur.role_id=r.id LEFT JOIN role_permissions rp ON rp.role_id=r.id GROUP BY r.id ORDER BY r.name')->fetchAll();
        View::render('admin/roles', compact('roles'));
    }

    public function roleForm(): void
    {
        Auth::requirePermission('roles.manage');
        $id = (int) Request::input('id');
        $role = null;
        $selected = [];
        $pdo = Database::connection();
        if ($id) {
            $stmt = $pdo->prepare('SELECT * FROM roles WHERE id=?');
            $stmt->execute([$id]);
            $role = $stmt->fetch();
            if (!$role) throw new HttpException(404, 'Role not found.');
            $stmt = $pdo->prepare('SELECT permission_id FROM role_permissions WHERE role_id=?');
            $stmt->execute([$id]);
            $selected = $stmt->fetchAll(\PDO::FETCH_COLUMN);
        }
        $permissions = $pdo->query('SELECT * FROM permissions ORDER BY name')->fetchAll();
        $permissionGroups = $this->permissionGroups($permissions);
        View::render('admin/role-form', compact('role', 'permissions', 'selected', 'permissionGroups'));
    }

    private function permissionGroups(array $permissions): array
    {
        $extensionPermissions = []; $groups = [];
        foreach (ModuleRegistry::catalog() as $extension) {
            $key = 'extension:' . $extension['id'];
            $groups[$key] = ['key'=>$key,'name'=>$extension['name'],'type'=>ucfirst($extension['type']),'version'=>$extension['version'],'enabled'=>$extension['enabled'],'permissions'=>[]];
            foreach ($extension['permissions'] ?? [] as $definition) if (!empty($definition['slug'])) $extensionPermissions[(string)$definition['slug']] = $key;
        }
        $coreCategories = [
            'users-organizations'=>['Users and organizations',['users.','organizations.','roles.','agency_']],
            'incidents'=>['Incidents and operational records',['incidents.','incident_']],
            'eoc'=>['EOC operations',['eoc.']],
            'sitreps'=>['Situation reports (SITREPs)',['sitreps.']],
            'neris'=>['NERIS reporting',['neris_']],
            'security'=>['Security, sessions, and accounts',['security.','sessions.','account.']],
            'system'=>['System, modules, and health',['modules.','health.','scheduler.','updates.']],
            'administration'=>['Administration, audit, and settings',['audit.','settings.','changelog.','incident_config.']],
            'pager-core'=>['Pager configuration',['pager_']],
            'other'=>['Other Core permissions',[]],
        ];
        foreach ($coreCategories as $key=>$definition) $groups['core:'.$key]=['key'=>'core:'.$key,'name'=>$definition[0],'type'=>'Core','version'=>null,'enabled'=>true,'permissions'=>[]];
        foreach ($permissions as $permission) {
            $slug=(string)$permission['slug']; $groupKey=$extensionPermissions[$slug]??null;
            if (!$groupKey) {
                foreach ($coreCategories as $key=>$definition) foreach ($definition[1] as $prefix) if (str_starts_with($slug,$prefix)) {$groupKey='core:'.$key;break 2;}
                $groupKey??='core:other';
            }
            $groups[$groupKey]['permissions'][]=$permission;
        }
        $groups=array_values(array_filter($groups,fn($group)=>$group['permissions']));
        usort($groups,fn($a,$b)=>[$a['type']==='Core'?0:1,$a['name']]<=>[$b['type']==='Core'?0:1,$b['name']]);
        return $groups;
    }

    public function saveRole(): void
    {
        Auth::requirePermission('roles.manage');
        Csrf::verify();
        $id = (int) Request::input('id');
        $name = trim((string) Request::input('name'));
        $description = trim((string) Request::input('description'));
        $permissions = array_values(array_unique(array_filter(array_map('intval', (array) Request::input('permissions', [])))));
        if (!$name || mb_strlen($name) > 120 || mb_strlen($description) > 500) throw new HttpException(422, 'Enter a valid role name and description.');
        $pdo = Database::connection();
        $system = false;
        $slug = '';
        if ($id) {
            $stmt = $pdo->prepare('SELECT is_system,slug FROM roles WHERE id=?');
            $stmt->execute([$id]);
            $existing = $stmt->fetch();
            if (!$existing) throw new HttpException(404, 'Role not found.');
            $system = (bool) $existing['is_system'];
            $slug = (string) $existing['slug'];
        }
        $duplicate = $pdo->prepare('SELECT id FROM roles WHERE LOWER(name)=LOWER(?) AND id<>?');
        $duplicate->execute([$name, $id]);
        if ($duplicate->fetchColumn()) throw new HttpException(409, 'Another role already uses that name.');
        if ($permissions) {
            $marks = implode(',', array_fill(0, count($permissions), '?'));
            $valid = $pdo->prepare("SELECT COUNT(*) FROM permissions WHERE id IN ($marks)");
            $valid->execute($permissions);
            if ((int) $valid->fetchColumn() !== count($permissions)) throw new HttpException(422, 'One or more selected permissions no longer exist. Reload the role form and try again.');
        }
        if ($slug === 'system-admin') $permissions = array_map('intval', $pdo->query('SELECT id FROM permissions')->fetchAll(\PDO::FETCH_COLUMN));
        $pdo->beginTransaction();
        try {
            if ($id) $pdo->prepare('UPDATE roles SET name=?,description=? WHERE id=?')->execute([$name, $description, $id]);
            else {
                $slug = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $name), '-'));
                if (!$slug) throw new HttpException(422, 'The role name must contain letters or numbers.');
                $duplicateSlug = $pdo->prepare('SELECT id FROM roles WHERE slug=?');
                $duplicateSlug->execute([$slug]);
                if ($duplicateSlug->fetchColumn()) throw new HttpException(409, 'Another role already uses that generated identifier. Choose a different name.');
                $pdo->prepare('INSERT INTO roles(name,slug,description,is_system,created_at) VALUES(?,?,?,0,NOW())')->execute([$name, $slug, $description]);
                $id = (int) $pdo->lastInsertId();
            }
            $pdo->prepare('DELETE FROM role_permissions WHERE role_id=?')->execute([$id]);
            $insert = $pdo->prepare('INSERT INTO role_permissions(role_id,permission_id) VALUES(?,?)');
            foreach ($permissions as $permission) $insert->execute([$id, $permission]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('admin.role_saved', 'role', $id, ['system' => $system]);
        Session::flash('success', $slug === 'system-admin' ? 'System Administrators retain every permission.' : 'Role permissions saved.');
        Url::redirect('admin/roles');
    }
}
