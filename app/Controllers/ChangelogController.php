<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Audit;use App\Core\Auth;use App\Core\Csrf;use App\Core\Database;use App\Core\HttpException;use App\Core\Request;use App\Core\Session;use App\Core\Url;use App\Core\View;
final class ChangelogController
{
 private const STATUSES=['planned','in_development','ready_for_testing','released'];
 public function publicIndex():void{$releases=Database::connection()->query("SELECT * FROM changelog_releases WHERE is_public=1 AND status='released'")->fetchAll();$this->sortReleases($releases);View::render('changelog/index',compact('releases'),'public');}
 public function adminIndex():void{Auth::requirePermission('changelog.manage');$releases=Database::connection()->query('SELECT c.*,u.name updated_by_name FROM changelog_releases c LEFT JOIN users u ON u.id=c.updated_by')->fetchAll();$this->sortReleases($releases);View::render('admin/changelog/index',compact('releases'));}
 public function create():void{Auth::requirePermission('changelog.manage');$this->form();}
 public function edit():void{Auth::requirePermission('changelog.manage');$id=(int)Request::input('id');$s=Database::connection()->prepare('SELECT * FROM changelog_releases WHERE id=?');$s->execute([$id]);$release=$s->fetch();if(!$release)throw new HttpException(404,'Changelog entry not found.');$this->form($release);}
 public function store():void{$this->save(null);}
 public function update():void{$this->save((int)Request::input('id'));}
 private function form(?array $release=null):void{$statuses=self::STATUSES;View::render('admin/changelog/form',compact('release','statuses'));}
 private function save(?int $id):void
 {
  Auth::requirePermission('changelog.manage');Csrf::verify();$version=trim((string)Request::input('version'));$title=trim((string)Request::input('title'));$summary=trim((string)Request::input('summary'));$status=(string)Request::input('status');$date=trim((string)Request::input('release_date'));$public=Request::input('is_public')?1:0;$pinned=Request::input('is_pinned')?1:0;
  if(!preg_match('/^[0-9A-Za-z][0-9A-Za-z.\-_]{0,39}$/',$version)||!$title||mb_strlen($title)>190||!in_array($status,self::STATUSES,true))$this->fail('Enter a valid version, title, and release status.',$id);if(mb_strlen($summary)>30000)$this->fail('The summary must be 30,000 characters or fewer.',$id);if($date!==''&&!$this->validDate($date))$this->fail('Enter a valid release date.',$id);if($public&&$status!=='released')$this->fail('Only entries marked Released can be publicly visible.',$id);
  $pdo=Database::connection();if($id){$existing=$pdo->prepare('SELECT id FROM changelog_releases WHERE id=?');$existing->execute([$id]);if(!$existing->fetchColumn())throw new HttpException(404,'Changelog entry not found.');}$duplicate=$pdo->prepare('SELECT id FROM changelog_releases WHERE version=? AND id<>?');$duplicate->execute([$version,$id??0]);if($duplicate->fetchColumn())$this->fail('That version already has a changelog entry.',$id);$additions=$this->notes('additions');$improvements=$this->notes('improvements');$fixes=$this->notes('fixes');$securityNotes=$this->notes('security_notes');foreach([$additions,$improvements,$fixes,$securityNotes] as $notes){if(mb_strlen($notes)>100000)$this->fail('Each release-notes section must be 100,000 characters or fewer.',$id);}$fields=[$version,$title,$summary,$status,$date?:null,$additions,$improvements,$fixes,$securityNotes,$public,$pinned,(int)Auth::user()['id']];
  if($id){$pdo->prepare('UPDATE changelog_releases SET version=?,title=?,summary=?,status=?,release_date=?,additions=?,improvements=?,fixes=?,security_notes=?,is_public=?,is_pinned=?,updated_by=?,updated_at=NOW() WHERE id=?')->execute([...$fields,$id]);$action='changelog.updated';}else{$pdo->prepare('INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([...$fields,(int)Auth::user()['id']]);$id=(int)$pdo->lastInsertId();$action='changelog.created';}
  Audit::log($action,'changelog_release',$id,['version'=>$version,'status'=>$status,'public'=>(bool)$public]);Session::flash('success','Changelog entry saved.');Url::redirect('admin/changelog');
 }
 private function notes(string $key):string{return trim(str_replace(["\r\n","\r"],"\n",(string)Request::input($key)));}
 private function sortReleases(array &$releases):void{usort($releases,static function(array $left,array $right):int{$pinned=(int)$right['is_pinned']<=>(int)$left['is_pinned'];if($pinned!==0)return$pinned;$version=version_compare((string)$right['version'],(string)$left['version']);if($version!==0)return$version;return(int)$right['id']<=>(int)$left['id'];});}
 private function validDate(string $date):bool{$d=\DateTimeImmutable::createFromFormat('!Y-m-d',$date);return $d&&$d->format('Y-m-d')===$date;}
 private function fail(string $message,?int $id):never{Session::flash('error',$message);Url::redirect($id?'admin/changelog/edit?id='.$id:'admin/changelog/create');}
}
