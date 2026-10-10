<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Auth,Csrf,HttpException,Request,Session,Url,View};
use Modules\AgencyProcedures\DocumentRecovery;
final class RecoveryController
{
    public function index():void
    {
        DocumentRecovery::requireAdmin();$id=(int)Request::input('id');if(Request::isPost()){Csrf::verify();$pending=Session::get('document_recovery_preview');if(!is_array($pending)||($pending['id']??0)!==$id||($pending['user_id']??0)!==(int)Auth::user()['id']||($pending['expires']??0)<time())throw new HttpException(409,'Preview this document recovery again before applying it.');$action=(string)Request::input('action');DocumentRecovery::apply($id,$action,(string)Request::input('confirmation'),(string)Request::input('reason'),$pending['fingerprint']);Session::forget('document_recovery_preview');Session::flash('success',$action==='correction'?'Correction draft authorized. Edit it, submit for review, then approve the replacement revision.':'Document removed from the live library. Revisions, files and approval history remain.');Url::redirect('procedures/manage?id='.$id);}
        $preview=DocumentRecovery::preview($id);Session::put('document_recovery_preview',['id'=>$id,'user_id'=>(int)Auth::user()['id'],'expires'=>time()+600,'fingerprint'=>$preview['fingerprint']]);View::renderModule('agency-procedures','recovery',$preview);
    }
}
