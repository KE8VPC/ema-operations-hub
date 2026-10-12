<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/active911-cad/src/DispatchIdentity.php';
use Modules\Active911Cad\DispatchIdentity;
$pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$pdo->exec('CREATE TABLE cad_events(id INTEGER PRIMARY KEY,provider_profile_id INTEGER,provider_event_id TEXT,cad_number TEXT,review_state TEXT,review_note TEXT)');
$insert=$pdo->prepare("INSERT INTO cad_events VALUES(?,?,?,?,'pending',NULL)");
$count=0;
function verify(bool $condition):void{global $count;if(!$condition)throw new RuntimeException('Dispatch identity assertion failed');$count++;}
foreach([['FIRE','CERT','EMA'],['EMA','CERT','FIRE']] as $order){
    $pdo->exec('DELETE FROM cad_events');
    foreach($order as $index=>$id){verify(DispatchIdentity::find($pdo,1,$id,'RUN-1')===null);$insert->execute([$index+1,1,$id,'RUN-1']);}
    foreach($order as $index=>$id){verify(DispatchIdentity::find($pdo,1,$id,'RUN-1')['id']===$index+1);}
    verify(DispatchIdentity::find($pdo,2,'FIRE','RUN-1')===null);
    verify(DispatchIdentity::find($pdo,1,null,'RUN-1')===null);
}
$insert->execute([10,1,null,'LEGACY']);
verify(DispatchIdentity::find($pdo,1,null,'LEGACY')['id']===10);
verify(DispatchIdentity::find($pdo,1,'NEW-ALERT','LEGACY')===null);
verify(DispatchIdentity::find($pdo,1,null,null)===null);
echo "$count dispatch identity checks passed.\n";
