<?php
declare(strict_types=1);
namespace Modules\Hazmat;
use App\Core\{Auth,Csrf,ErrorHandler,HazmatEvidence,HttpException,ModuleRegistry,Request,Session,Url,View};

final class EvidenceController
{
    private function access(): void
    {
        Auth::requirePermission('hazmat.view');
        ModuleRegistry::requireActive('hazmat');
        if (!isset(ModuleRegistry::available()['hazmat'])) throw new HttpException(403, 'HazMat is unavailable.');
        header('Cache-Control: private, no-store');
    }

    private function destination(): array
    {
        $type = Request::input('target_type', '');
        $id = Request::input('target_id', '');
        if (!is_string($type) || !in_array($type,['incident','sitrep','eoc'],true)
            || !is_scalar($id) || !preg_match('/^[1-9][0-9]{0,17}$/D',(string)$id)) throw new HttpException(422, 'Choose a valid destination record.');
        return [$type,(int)$id];
    }

    public function index(): void
    {
        $this->access();
        [$type,$id] = $this->destination();
        $target = HazmatEvidence::target($type,$id);
        $copies = HazmatEvidence::forTarget($type,$id);
        $canAttach = HazmatEvidence::canAttach($type,$id);
        $ready = HazmatEvidence::ready();
        $query = Request::input('q','');
        $source = Request::input('source_id','');
        if (!is_string($query) || !is_string($source)) throw new HttpException(422,'Enter a chemical search or choose a source row.');
        $query = mb_substr(trim($query),0,200);
        $matches=[]; $selected=null; $metadata=null; $unavailable=false;
        try {
            $catalog = new RegulatoryCatalog();
            $metadata = $catalog->metadata();
            $matches = $catalog->search($query);
            if ($source !== '') $selected=$catalog->find($source);
        } catch (\Throwable $e) { $unavailable=true; ErrorHandler::log($e,'hazmat-catalog'); }
        if ($source !== '' && !$selected && !$unavailable) throw new HttpException(404,'The selected source edition or row is unavailable.');
        View::renderModule('hazmat','attachments',compact('type','id','target','copies','canAttach','ready','query','matches','selected','metadata','unavailable'));
    }

    public function attach(): void
    {
        $this->access(); Auth::requirePermission('hazmat.link'); Csrf::verify();
        [$type,$id]=$this->destination();
        $source=Request::input('source_id',''); $context=Request::input('context','');
        if (!is_string($source) || !is_string($context)) throw new HttpException(422,'Choose a source row and enter text context.');
        HazmatEvidence::attach($type,$id,$source,$context);
        Session::flash('success','Fixed HazMat reference saved. Later catalog updates will not change this copy.');
        Url::redirect(self::recordUrl($type,$id));
    }

    public function detach(): void
    {
        $this->access(); Auth::requirePermission('hazmat.link'); Csrf::verify();
        [$type,$id]=$this->destination();
        $copy=Request::input('copy_id','');
        if (!is_scalar($copy) || !preg_match('/^[1-9][0-9]{0,17}$/D',(string)$copy)) throw new HttpException(422,'Choose an attached copy.');
        HazmatEvidence::detach($type,$id,(int)$copy);
        Session::flash('success','Reference removed from the current record. Its saved source copy and prior SITREP revisions are retained.');
        Url::redirect(self::recordUrl($type,$id));
    }

    public static function recordUrl(string $type,int $id): string
    {
        return match($type){'incident'=>'incidents/view?id=','sitrep'=>'sitreps/view?id=','eoc'=>'eoc/view?id=',default=>throw new HttpException(422,'Invalid record type.')}.$id;
    }
}
