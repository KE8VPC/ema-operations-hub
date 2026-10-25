<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Controllers;
use App\Core\{Auth,Csrf,Database,HttpException,Request,Session,Url,View};
use Modules\EocCoordination\Core\EocDeletion;
final class EocRecoveryController
{
    public function index():void
    {
        EocDeletion::requireAdmin();$available=EocDeletion::available();$search=trim((string)Request::input('q'));$page=max(1,(int)Request::input('page',1));$total=0;$lastPage=1;$activations=[];
        if($available){$where='1=1';$args=[];if(\App\Core\SingleAgencyMode::enabled()){$where='a.organization_id=?';$args=[\App\Core\SingleAgencyMode::organizationId()];}if($search!==''){$where.=' AND (a.name LIKE ? OR a.activation_number LIKE ? OR o.name LIKE ?)';array_push($args,...array_fill(0,3,'%'.$search.'%'));}$pdo=Database::connection();$q=$pdo->prepare('SELECT COUNT(*) FROM eoc_activations a JOIN organizations o ON o.id=a.organization_id WHERE '.$where);$q->execute($args);$total=(int)$q->fetchColumn();$lastPage=max(1,(int)ceil($total/10));$page=min($page,$lastPage);$offset=($page-1)*10;$q=$pdo->prepare('SELECT a.*,o.name organization_name FROM eoc_activations a JOIN organizations o ON o.id=a.organization_id WHERE '.$where.' ORDER BY a.activated_at DESC,a.id DESC LIMIT 10 OFFSET '.$offset);$q->execute($args);$activations=$q->fetchAll();}
        View::renderModule('eoc-coordination','admin/recovery',compact('available','search','page','total','lastPage','activations'));
    }
    public function delete():void
    {
        EocDeletion::requireAdmin();$id=(int)Request::input('id');if(Request::isPost()){Csrf::verify();$pending=Session::get('eoc_delete_preview');if(!is_array($pending)||($pending['id']??0)!==$id||($pending['user_id']??0)!==(int)Auth::user()['id']||($pending['expires']??0)<time())throw new HttpException(409,'Preview this activation deletion again before applying it.');EocDeletion::delete($id,(string)Request::input('confirmation'),(string)Request::input('reason'),$pending['fingerprint']);Session::forget('eoc_delete_preview');Session::flash('success','Activation permanently deleted. Incidents and SITREPs remain. Linked public operational status is hidden for review.');Url::redirect('admin/eoc-recovery');}
        $preview=EocDeletion::preview($id);if(!$preview['blocked'])Session::put('eoc_delete_preview',['id'=>$id,'user_id'=>(int)Auth::user()['id'],'expires'=>time()+600,'fingerprint'=>$preview['fingerprint']]);else Session::forget('eoc_delete_preview');View::renderModule('eoc-coordination','admin/delete',$preview);
    }
}
