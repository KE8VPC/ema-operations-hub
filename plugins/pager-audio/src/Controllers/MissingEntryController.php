<?php
declare(strict_types=1);
namespace Plugins\PagerAudio\Controllers;
use App\Core\{Auth,Audit,Csrf,Database,HttpException,Request,Session,Url};
use Plugins\PagerAudio\MissingEntryRemoval;
final class MissingEntryController
{
    public function remove():void{$this->change(false);}
    public function restore():void{$this->change(true);}
    private function change(bool $restore):void
    {
        Auth::requirePermission('pager_audio.manage');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Removing missing entries requires a System Administrator.');
        Csrf::verify();
        if(Request::input('confirm')!=='1')throw new HttpException(422,'Confirm the recording entry action before continuing.');
        $id=filter_var(Request::input('id'),FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        if($id===false)throw new HttpException(422,'Choose a valid recording entry.');
        $pdo=Database::connection();if(!MissingEntryRemoval::available($pdo))throw new HttpException(503,'Apply the Pager Audio missing-entry migration first.');
        $changed=MissingEntryRemoval::change($pdo,$id,(int)Auth::user()['id'],$restore);
        if($changed)Audit::log($restore?'pager_audio.entry_restored':'pager_audio.missing_entry_removed','pager_audio',$id,['recoverable'=>true,'source_file_deleted'=>false]);
        Session::flash('success',$restore?'Entry restored to the list. This does not restore the missing MP3.':'Missing entry removed from the list. It can be restored from Removed entries. No source file was deleted.');
        Url::redirect($restore?'pager-audio?removed=1':'pager-audio');
    }
}
