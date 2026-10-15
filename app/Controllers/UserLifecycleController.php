<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Auth,Audit,Csrf,Database,HttpException,Request,Session,Url,View};

final class UserLifecycleController
{
    private function authorize(): void
    {
        Auth::requirePermission('users.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Only a System Administrator may delete or restore users.');
    }

    public function index(): void
    {
        $this->authorize();
        $users = Database::connection()->query('SELECT u.id,u.name,u.email,u.is_active,d.deleted_at,d.reason FROM users u LEFT JOIN deleted_users d ON d.user_id=u.id ORDER BY u.name')->fetchAll();
        View::render('admin/user-lifecycle', compact('users'));
    }

    public function history(): void
    {
        $this->authorize();
        $input=Request::input('id');
        $id=is_scalar($input)?(int)$input:0;
        $pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT id,name FROM users WHERE id=?');$stmt->execute([$id]);$user=$stmt->fetch();
        if(!$user)throw new HttpException(404,'User not found.');
        $stmt=$pdo->prepare('SELECT COUNT(*) FROM user_lifecycle_events WHERE user_id=?');$stmt->execute([$id]);$total=(int)$stmt->fetchColumn();
        $lastPage=max(1,(int)ceil($total/25));$input=Request::input('page',1);$page=is_scalar($input)?max(1,min($lastPage,(int)$input)):1;
        $stmt=$pdo->prepare('SELECT e.action,e.reason,e.created_at,a.name actor_name FROM user_lifecycle_events e LEFT JOIN users a ON a.id=e.actor_id WHERE e.user_id=:user ORDER BY e.created_at DESC,e.id DESC LIMIT :limit OFFSET :offset');
        $stmt->bindValue(':user',$id,\PDO::PARAM_INT);$stmt->bindValue(':limit',25,\PDO::PARAM_INT);$stmt->bindValue(':offset',($page-1)*25,\PDO::PARAM_INT);$stmt->execute();$events=$stmt->fetchAll();
        View::render('admin/user-lifecycle-history',compact('user','events','total','page','lastPage'));
    }

    public function change(): void
    {
        $this->authorize(); Csrf::verify();
        $id = (int) Request::input('id');
        $actor = (int) Auth::user()['id'];
        $action = (string) Request::input('action');
        $reason = trim((string) Request::input('reason'));
        if (!in_array($action, ['delete','restore'], true) || mb_strlen($reason)<5 || mb_strlen($reason)>500) throw new HttpException(422, 'Choose delete or restore and enter a reason between 5 and 500 characters.');
        if ($id === $actor) throw new HttpException(409, 'You cannot delete or restore your current signed-in account.');
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            $admins = $pdo->query("SELECT u.id FROM users u JOIN user_roles ur ON ur.user_id=u.id JOIN roles r ON r.id=ur.role_id WHERE u.is_active=1 AND r.slug='system-admin' ORDER BY u.id FOR UPDATE")->fetchAll(\PDO::FETCH_COLUMN);
            $admins = array_unique(array_map('intval', $admins));
            if (!in_array($actor,$admins,true)) throw new HttpException(403, 'Your active System Administrator access changed.');
            $stmt = $pdo->prepare('SELECT id FROM users WHERE id=? FOR UPDATE'); $stmt->execute([$id]);
            if (!$stmt->fetchColumn()) throw new HttpException(404, 'User not found.');
            $stmt = $pdo->prepare('SELECT user_id FROM deleted_users WHERE user_id=?'); $stmt->execute([$id]);
            $deleted = (bool) $stmt->fetchColumn();
            if (($action==='delete' && $deleted) || ($action==='restore' && !$deleted)) throw new HttpException(409, 'The account state changed. Refresh the page before trying again.');
            if ($action==='delete' && in_array($id,$admins,true) && count($admins)<=1) throw new HttpException(409, 'The last active System Administrator cannot be deleted.');
            \App\Core\EmailTokens::revokeUser($id);
            // Both operations leave the account inactive; restoration never grants access.
            $pdo->prepare('UPDATE users SET is_active=0,updated_at=NOW() WHERE id=?')->execute([$id]);
            $pdo->prepare('UPDATE app_sessions SET revoked_at=NOW() WHERE user_id=? AND revoked_at IS NULL')->execute([$id]);
            $pdo->prepare('UPDATE user_organizations SET is_active=0,updated_at=NOW() WHERE user_id=?')->execute([$id]);
            if ($action==='delete') {
                $pdo->prepare('INSERT INTO deleted_users(user_id,deleted_by,deleted_at,reason) VALUES(?,?,NOW(),?)')->execute([$id,$actor,$reason]);
                $hasDevices = (int) $pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='field_devices'")->fetchColumn();
                if ($hasDevices) $pdo->prepare("UPDATE field_devices SET status='revoked',revoked_at=NOW(),updated_at=NOW() WHERE user_id=? AND revoked_at IS NULL")->execute([$id]);
            } else {
                $pdo->prepare('DELETE FROM deleted_users WHERE user_id=?')->execute([$id]);
            }
            // Record lifecycle history in the same transaction; do not silently lose the reason.
            $pdo->prepare('INSERT INTO user_lifecycle_events(user_id,actor_id,action,reason,created_at) VALUES(?,?,?,?,NOW())')->execute([$id,$actor,$action,$reason]);
            $pdo->commit();
        } catch (\Throwable $error) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $error;
        }
        Audit::log('admin.user_'.$action, 'user', $id, ['reason'=>$reason]);
        Session::flash('success', $action==='delete' ? 'User deleted recoverably. Historical records are retained.' : 'User restored as inactive. Review roles and memberships before explicitly reactivating.');
        Url::redirect('admin/users/lifecycle');
    }
}
