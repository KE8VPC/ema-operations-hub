<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures\Controllers;
use App\Core\{Auth,Audit,Csrf,Database,HttpException,Request,Session,Url,View};
use Modules\AgencyProcedures\Procedures;
final class ProcedureController
{
    private function authorize(): void
    {
        Auth::requirePermission('procedures.view');
        Auth::requirePermission('procedures.manage');
    }
    private function text(string $name): string
    {
        $value=Request::input($name,'');
        if (!is_string($value)) throw new HttpException(422,'Invalid form value.');
        return trim($value);
    }
    public function index(): void
    {
        $this->authorize();
        $organizations=Procedures::organizations();
        $query=mb_substr($this->text('q'),0,200);
        $filter=$this->text('filter');
        if (!in_array($filter,['','draft','published','archived'],true)) throw new HttpException(422,'Select a valid procedure status.');
        $listing=Procedures::managementPage($query,$filter,max(1,(int)$this->text('page')));
        $procedures=$listing['rows'];
        $editing=null;
        $id=(int)$this->text('id');
        if ($id) {
            $s=Database::connection()->prepare('SELECT * FROM help_local_procedures WHERE id=?');
            $s->execute([$id]); $editing=$s->fetch();
            if (!$editing) throw new HttpException(404,'Procedure not found.');
            Procedures::requireOrganization((int)$editing['organization_id']);
        }
        View::renderModule('agency-procedures','manage',compact('organizations','procedures','editing','query','filter','listing'));
    }
    public function save(): void
    {
        $this->authorize(); Csrf::verify();
        $id=(int)$this->text('id'); $org=(int)$this->text('organization_id');
        $title=$this->text('title'); $body=$this->text('body'); $status=$this->text('status');
        $revision=(int)$this->text('revision');
        if ($title==='' || mb_strlen($title)>190 || $body==='' || mb_strlen($body)>30000 || !in_array($status,['draft','published','archived'],true))
            throw new HttpException(422,'Enter a title, procedure text (up to 30,000 characters), and valid status.');
        Procedures::requireOrganization($org);
        $pdo=Database::connection();
        $pdo->beginTransaction();
        try {
            if ($id) {
                $s=$pdo->prepare('SELECT organization_id,revision FROM help_local_procedures WHERE id=? FOR UPDATE');
                $s->execute([$id]); $old=$s->fetch();
                if (!$old) throw new HttpException(404,'Procedure not found.');
                Procedures::requireOrganization((int)$old['organization_id']);
                if ((int)$old['organization_id']!==$org) throw new HttpException(422,'The owning organization cannot be changed.');
                if ((int)$old['revision']!==$revision) throw new HttpException(409,'This procedure changed. Reload it before editing again.');
                $s=$pdo->prepare('UPDATE help_local_procedures SET title=?,body=?,status=?,revision=revision+1,updated_by=?,updated_at=NOW() WHERE id=?');
                $s->execute([$title,$body,$status,Auth::user()['id'],$id]);
                $revision++;
            } else {
                $s=$pdo->prepare('INSERT INTO help_local_procedures (organization_id,title,body,status,updated_by,created_at,updated_at) VALUES (?,?,?,?,?,NOW(),NOW())');
                $s->execute([$org,$title,$body,$status,Auth::user()['id']]);
                $id=(int)$pdo->lastInsertId(); $revision=1;
            }
            Audit::log('help.procedure_saved','help_local_procedure',$id,['organization_id'=>$org,'status'=>$status,'revision'=>$revision]);
            $pdo->commit();
        } catch (\Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        Session::flash('success','Local procedure saved.');
        Url::redirect('procedures/manage');
    }
}

