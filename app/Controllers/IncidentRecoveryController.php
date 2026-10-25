<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Auth,Csrf,HttpException,IncidentDeletion,Request,Session,Url,View};
final class IncidentRecoveryController
{
    public function reassign():void
    {
        \App\Core\IncidentReassignment::requireAdmin();if(\App\Core\SingleAgencyMode::enabled())throw new HttpException(409,'Agency reassignment is unavailable in a single-agency installation.');$id=(int)Request::input('id');$destinationId=(int)Request::input('destination_id');$keepPrevious=(string)Request::input('keep_previous')==='1';
        if(Request::isPost()){
            Csrf::verify();$pending=Session::get('incident_move_preview');
            if(!is_array($pending)||($pending['id']??0)!==$id||($pending['destination_id']??0)!==$destinationId||($pending['keep_previous']??false)!==$keepPrevious||($pending['user_id']??0)!==(int)Auth::user()['id']||($pending['expires']??0)<time())throw new HttpException(409,'Preview this agency correction again before applying it.');
            \App\Core\IncidentReassignment::reassign($id,$destinationId,$keepPrevious,(string)Request::input('confirmation'),(string)Request::input('reason'),$pending['fingerprint']);Session::forget('incident_move_preview');Session::flash('success','Owning agency corrected. Linked agency-specific records and original source details retain their ownership. Review call rules separately for future calls.');Url::redirect('incidents/view?id='.$id);
        }
        $pdo=\App\Core\Database::connection();$q=$pdo->prepare('SELECT i.*,o.name organization_name FROM incidents i JOIN organizations o ON o.id=i.organization_id WHERE i.id=?');$q->execute([$id]);$incident=$q->fetch();if(!$incident)throw new HttpException(404,'Incident not found.');$q=$pdo->prepare('SELECT id,name FROM organizations WHERE id<>? AND is_active=1 AND can_own_incidents=1 ORDER BY name');$q->execute([$incident['organization_id']]);$destinations=$q->fetchAll();
        $preview=$destinationId?\App\Core\IncidentReassignment::preview($id,$destinationId,$keepPrevious):null;
        if($preview)Session::put('incident_move_preview',['id'=>$id,'destination_id'=>$destinationId,'keep_previous'=>$keepPrevious,'user_id'=>(int)Auth::user()['id'],'expires'=>time()+600,'fingerprint'=>$preview['fingerprint']]);else Session::forget('incident_move_preview');View::render('incidents/reassign',compact('incident','destinations','destinationId','keepPrevious','preview'));
    }
    public function delete():void
    {
        IncidentDeletion::requireAdmin();$id=(int)Request::input('id');
        if(Request::isPost()){
            Csrf::verify();$pending=Session::get('incident_delete_preview');
            if(!is_array($pending)||($pending['id']??0)!==$id||($pending['user_id']??0)!==(int)Auth::user()['id']||($pending['expires']??0)<time())throw new HttpException(409,'Preview the deletion again before applying it.');
            IncidentDeletion::delete($id,(string)Request::input('confirmation'),(string)Request::input('reason'),(string)$pending['fingerprint']);Session::forget('incident_delete_preview');Session::flash('success','Incident permanently deleted. Independent records and source files were retained as shown in the preview.');Url::redirect('incidents');
        }
        $preview=IncidentDeletion::preview($id);
        if(!$preview['blocked']&&!$preview['jobs'])Session::put('incident_delete_preview',['id'=>$id,'user_id'=>(int)Auth::user()['id'],'expires'=>time()+600,'fingerprint'=>$preview['fingerprint']]);else Session::forget('incident_delete_preview');
        View::render('incidents/delete',$preview);
    }
}
