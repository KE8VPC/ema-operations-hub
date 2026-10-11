<?php
declare(strict_types=1);
namespace App\Core;

/** Site Administrator recovery. IDs and record contents remain stable; source deletion is separate. */
final class OrganizationTransfer
{
    private const DUPLICATES=[
        'user_organizations'=>['organization_id','user_id'],
        'agency_automation_preferences'=>['organization_id','automation_key'],
        'agency_user_roles'=>['organization_id','user_id','role_id'],
        'organization_capability_assignments'=>['organization_id','capability_id'],
        'agency_relationships'=>['owner_organization_id','partner_organization_id'],
        'incident_organizations'=>['incident_id','organization_id'],
        'incident_shares'=>['incident_id','organization_id'],
        'situational_dashboard_agency_shares'=>['dashboard_id','organization_id'],
        'neris_type_suggestions'=>['organization_id','local_type_id'],
    ];
    private const RETAIN=['audit_logs','core_backups'];
    private const HISTORY_COLUMNS=['reviewed_organization_id','approved_organization_id'];
    private static function admin():void {Auth::requirePermission('organizations.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Organization transfers require Site Administrator access.');}
    private static function inventory(\PDO $pdo):array
    {
        $columns=[];
        foreach($pdo->query("SELECT c.TABLE_NAME,c.COLUMN_NAME,c.DATA_TYPE FROM information_schema.COLUMNS c JOIN information_schema.TABLES t ON t.TABLE_SCHEMA=c.TABLE_SCHEMA AND t.TABLE_NAME=c.TABLE_NAME WHERE c.TABLE_SCHEMA=DATABASE() AND t.TABLE_TYPE='BASE TABLE' ORDER BY c.TABLE_NAME,c.ORDINAL_POSITION")->fetchAll() as $row){
            if(!preg_match('/^[a-zA-Z0-9_]+$/',$row['TABLE_NAME'].$row['COLUMN_NAME']))continue;
            $columns[$row['TABLE_NAME']][$row['COLUMN_NAME']]=$row['DATA_TYPE'];
        }
        $foreign=$pdo->query("SELECT TABLE_NAME,COLUMN_NAME,REFERENCED_TABLE_NAME,REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL")->fetchAll();
        $indexes=[];
        foreach($pdo->query("SELECT TABLE_NAME,INDEX_NAME,COLUMN_NAME FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND NON_UNIQUE=0 ORDER BY TABLE_NAME,INDEX_NAME,SEQ_IN_INDEX")->fetchAll() as $row)$indexes[$row['TABLE_NAME']][$row['INDEX_NAME']][]=$row['COLUMN_NAME'];
        return [$columns,$foreign,$indexes];
    }
    private static function expression(string $alias,string $column,array $map):string
    {
        $base=$alias.'.`'.$column.'`';if(!$map)return $base;$sql='CASE '.$base;foreach($map as $old=>$new)$sql.=' WHEN '.(int)$old.' THEN '.(int)$new;return $sql.' ELSE '.$base.' END';
    }
    private static function affected(string $alias,array $fields):string
    {
        $parts=[];foreach($fields as $column=>$map)$parts[]=$alias.'.`'.$column.'` IN ('.implode(',',array_map('intval',array_keys($map))).')';return $parts?'('.implode(' OR ',$parts).')':'0=1';
    }
    private static function duplicateJoin(array $key,array $fields,string $rightAlias='d'):string
    {
        $parts=[];foreach($key as $column){$left=self::expression('s',$column,$fields[$column]??[]);$right=self::expression($rightAlias,$column,$fields[$column]??[]);$parts[]=$left.' IS NOT NULL AND '.$right.' IS NOT NULL AND '.$left.'='.$right;}return implode(' AND ',$parts);
    }
    public static function preview(int $sourceId,int $destinationId):array
    {
        self::admin();if($sourceId<1||$destinationId<1||$sourceId===$destinationId)throw new HttpException(422,'Choose two different agencies.');
        $pdo=Database::connection();$q=$pdo->prepare('SELECT * FROM organizations WHERE id IN (?,?)');$q->execute([$sourceId,$destinationId]);$organizations=[];foreach($q->fetchAll() as $row)$organizations[(int)$row['id']]=$row;
        if(!isset($organizations[$sourceId],$organizations[$destinationId]))throw new HttpException(404,'Agency not found.');$source=$organizations[$sourceId];$destination=$organizations[$destinationId];$errors=[];
        if(!$destination['is_active'])$errors[]='The destination agency must be active.';
        [$columns,$foreign,$indexes]=self::inventory($pdo);$plan=[];$retained=[];
        foreach($columns as $table=>$fields){
            if($table==='organizations')continue;
            foreach($fields as $field=>$type){
                if(!in_array($type,['bigint','int','smallint','mediumint'],true)||!preg_match('/(?:^|_)organization_id$/',$field))continue;
                $q=$pdo->prepare('SELECT COUNT(*) FROM `'.$table.'` WHERE `'.$field.'`=?');$q->execute([$sourceId]);$count=(int)$q->fetchColumn();if(!$count)continue;
                if(in_array($table,self::RETAIN,true)||in_array($field,self::HISTORY_COLUMNS,true)){$retained[]=['table'=>$table,'column'=>$field,'count'=>$count];continue;}
                $plan[$table][$field]=[$sourceId=>$destinationId];
            }
        }
        // Include any nonstandard organization FK names, while leaving external provider agency IDs alone.
        foreach($foreign as $link){if($link['REFERENCED_TABLE_NAME']!=='organizations'||$link['REFERENCED_COLUMN_NAME']!=='id'||in_array($link['TABLE_NAME'],self::RETAIN,true)||in_array($link['COLUMN_NAME'],self::HISTORY_COLUMNS,true)||$link['TABLE_NAME']==='organizations')continue;
            $table=$link['TABLE_NAME'];$field=$link['COLUMN_NAME'];if(!isset($columns[$table][$field]))continue;$q=$pdo->prepare('SELECT COUNT(*) FROM `'.$table.'` WHERE `'.$field.'`=?');$q->execute([$sourceId]);if($q->fetchColumn())$plan[$table][$field]=[$sourceId=>$destinationId];
        }
        $entityMerges=[];
        if(isset($columns['reporting_system_entities'])){
            $q=$pdo->prepare('SELECT s.id source_id,d.id destination_id,s.reporting_system,s.external_entity_id old_identity,d.external_entity_id destination_identity FROM reporting_system_entities s JOIN reporting_system_entities d ON d.reporting_system=s.reporting_system AND d.organization_id=? WHERE s.organization_id=?');$q->execute([$destinationId,$sourceId]);$entityMerges=$q->fetchAll();
            foreach($entityMerges as $pair)foreach($foreign as $link)if($link['REFERENCED_TABLE_NAME']==='reporting_system_entities'&&$link['REFERENCED_COLUMN_NAME']==='id')$plan[$link['TABLE_NAME']][$link['COLUMN_NAME']][(int)$pair['source_id']]=(int)$pair['destination_id'];
        }
        $duplicates=[];$conflicts=[];
        foreach($plan as $table=>$fields){
            if(!isset($columns[$table]))continue;
            foreach($indexes[$table]??[] as $name=>$key){
                if(!array_intersect($key,array_keys($fields)))continue;
                if(in_array(null,$key,true)){$errors[]='A custom unique index on '.$table.' needs manual review.';continue;}
                $pk=$indexes[$table]['PRIMARY']??[];if(!$pk){$errors[]='The table '.$table.' has no stable key for safe transfer.';continue;}
                $distinct=[];foreach($pk as $column)$distinct[]='s.`'.$column.'` <=> d.`'.$column.'`';
                $sql='SELECT COUNT(*) FROM `'.$table.'` s JOIN `'.$table.'` d ON '.self::duplicateJoin($key,$fields).' WHERE '.self::affected('s',$fields).' AND NOT ('.implode(' AND ',$distinct).')';
                $known=self::DUPLICATES[$table]??[];$a=$known;$b=$key;sort($a);sort($b);
                if($known&&$a!==$b)$sql.=' AND NOT EXISTS(SELECT 1 FROM `'.$table.'` k WHERE '.self::duplicateJoin($known,$fields,'k').' AND NOT '.self::affected('k',$fields).')';
                // Direct source/destination sharing becomes self-sharing and is discarded deliberately.
                if($table==='agency_relationships')$sql.=' AND '.self::expression('s','owner_organization_id',$fields['owner_organization_id']??[]).'<>'.self::expression('s','partner_organization_id',$fields['partner_organization_id']??[]);
                // Existing destination reporting identities win; their linked fields are remapped instead.
                if($table==='reporting_system_entities'&&$entityMerges)$sql.=' AND s.id NOT IN ('.implode(',',array_map('intval',array_column($entityMerges,'source_id'))).')';
                $total=(int)$pdo->query($sql)->fetchColumn();if(!$total)continue;
                if($a===$b)$duplicates[$table]=$total;else $conflicts[]=['table'=>$table,'index'=>$name,'count'=>$total];
            }
        }
        if($conflicts)$errors[]='Resolve the conflicting entries shown below before transferring. They will not be discarded automatically.';
        if(isset($plan['users'])&&empty($destination['allows_user_accounts']))$errors[]='The destination agency must allow user accounts.';
        if(isset($plan['incidents'])&&empty($destination['can_own_incidents']))$errors[]='The destination agency must be allowed to own incidents.';
        if(isset($columns['scheduled_jobs'])){foreach($pdo->query("SELECT display_name FROM scheduled_jobs WHERE job_key IN ('active911_alert_poll','pager_audio_scan','pager_audio_reconcile','pager_audio_purge','gis_snapshot_step') AND lease_token IS NOT NULL AND lease_expires_at>NOW()")->fetchAll() as $job)$errors[]=$job['display_name'].' is running. Retry the preview after it finishes.';}
        if(isset($columns['document_library_change_requests'])){
            $q=$pdo->prepare("SELECT COUNT(*) FROM document_library_change_requests WHERE status IN ('pending','approved') AND ((owner_organization_id=? AND reviewer_organization_id=?) OR (owner_organization_id=? AND reviewer_organization_id=?))");$q->execute([$sourceId,$destinationId,$destinationId,$sourceId]);if($q->fetchColumn())$errors[]='Document change requests between these agencies would become self-reviewed. Cancel or reassign those requests before transferring.';
        }
        $settings=[];$q=$pdo->prepare("SELECT setting_key FROM app_settings WHERE setting_key LIKE ? OR (setting_key='public_home.organization_id' AND setting_value=?)");$q->execute(['appearance.agency.'.$sourceId.'.%',(string)$sourceId]);
        foreach($q->fetchAll() as $row){$old=$row['setting_key'];$new=str_replace('appearance.agency.'.$sourceId.'.','appearance.agency.'.$destinationId.'.',$old);$check=$pdo->prepare('SELECT 1 FROM app_settings WHERE setting_key=?');$check->execute([$new]);$settings[]=['old'=>$old,'new'=>$new,'keep_destination'=>$old!==$new&&(bool)$check->fetchColumn()];}
        $rows=[];foreach($plan as $table=>$fields){$q=$pdo->query('SELECT COUNT(*) FROM `'.$table.'` x WHERE '.self::affected('x',$fields));$rows[]=['table'=>$table,'count'=>(int)$q->fetchColumn()];}
        $fingerprint=hash('sha256',json_encode([$source,$destination,$rows,$duplicates,$entityMerges,$settings],JSON_THROW_ON_ERROR));
        return compact('source','destination','plan','rows','retained','duplicates','conflicts','entityMerges','settings','errors','fingerprint');
    }
    public static function transfer(int $sourceId,int $destinationId,string $confirmation,string $reason,?string $fingerprint=null):array
    {
        self::admin();if($confirmation!=='TRANSFER')throw new HttpException(422,'Type TRANSFER to move the reviewed agency data.');$reason=trim($reason);if($reason===''||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a short reason for the correction.');
        $pdo=Database::connection();$pdo->beginTransaction();
        try{
            $q=$pdo->prepare('SELECT id FROM organizations WHERE id IN (?,?) ORDER BY id FOR UPDATE');$q->execute([$sourceId,$destinationId]);$q->fetchAll();
            $pdo->query("SELECT job_key FROM scheduled_jobs WHERE job_key IN ('active911_alert_poll','pager_audio_scan','pager_audio_reconcile','pager_audio_purge','gis_snapshot_step') ORDER BY job_key FOR UPDATE")->fetchAll();
            $preview=self::preview($sourceId,$destinationId);if($preview['errors'])throw new HttpException(409,implode(' ',$preview['errors']));$plan=$preview['plan'];
            if($fingerprint!==null&&!hash_equals($preview['fingerprint'],$fingerprint))throw new HttpException(409,'The agencies or affected counts changed after preview. Preview the transfer again before applying.');
            $agencyRoles=[];if(AgencyWorkspace::ready()){$q=$pdo->prepare('SELECT user_id,role_id FROM agency_user_roles WHERE organization_id=?');$q->execute([$sourceId]);$agencyRoles=$q->fetchAll();$pdo->prepare('DELETE FROM agency_user_roles WHERE organization_id=?')->execute([$sourceId]);unset($plan['agency_user_roles']);}
            if(isset($plan['cad_provider_connections'])){
                $q=$pdo->prepare('UPDATE cad_provider_connections SET is_enabled=0,updated_at=NOW() WHERE organization_id=?');$q->execute([$sourceId]);
                $q=$pdo->query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='cad_provider_adapter_states'");if($q->fetchColumn())$pdo->prepare('UPDATE cad_provider_adapter_states s JOIN cad_provider_connections c ON c.id=s.connection_id SET s.polling_enabled=0 WHERE c.organization_id=?')->execute([$sourceId]);
            }
            if(isset($plan['pager_mp3_rules']))$pdo->prepare('UPDATE pager_mp3_rules SET is_active=0,updated_at=NOW() WHERE organization_id=?')->execute([$sourceId]);
            if(isset($plan['neris_reports']))$pdo->prepare("UPDATE neris_reports SET workflow_status='draft',ownership_confirmed_at=NULL,validated_at=NULL,validated_by=NULL,validation_errors=NULL,approved_at=NULL,approved_by=NULL,updated_by=?,updated_at=NOW() WHERE organization_id=?")->execute([Auth::user()['id'],$sourceId]);
            if(isset($plan['user_organizations']))$pdo->prepare('UPDATE user_organizations d JOIN user_organizations s ON s.user_id=d.user_id AND s.organization_id=? SET d.is_primary=GREATEST(d.is_primary,s.is_primary) WHERE d.organization_id=?')->execute([$sourceId,$destinationId]);
            if(isset($plan['organization_capability_assignments']))$pdo->prepare('UPDATE organization_capability_assignments SET is_primary=0 WHERE organization_id=?')->execute([$sourceId]);
            if(isset($plan['agency_relationships']))$pdo->prepare('DELETE FROM agency_relationships WHERE (owner_organization_id=? AND partner_organization_id IN (?,?)) OR (owner_organization_id=? AND partner_organization_id=?)')->execute([$sourceId,$sourceId,$destinationId,$destinationId,$sourceId]);
            foreach(self::DUPLICATES as $table=>$key){if(!isset($plan[$table]))continue;$fields=$plan[$table];$sql='DELETE s FROM `'.$table.'` s JOIN `'.$table.'` d ON '.self::duplicateJoin($key,$fields).' WHERE '.self::affected('s',$fields).' AND NOT '.self::affected('d',$fields);$pdo->exec($sql);}
            foreach($plan as $table=>$fields){
                $sets=[];foreach($fields as $column=>$map)$sets[]='`'.$column.'`='.self::expression('x',$column,$map);
                $where=self::affected('x',$fields);
                if($table==='reporting_system_entities'&&$preview['entityMerges'])$where.=' AND x.id NOT IN ('.implode(',',array_map('intval',array_column($preview['entityMerges'],'source_id'))).')';
                $pdo->exec('UPDATE `'.$table.'` x SET '.implode(',',$sets).' WHERE '.$where);
            }
            foreach($preview['entityMerges'] as $pair)$pdo->prepare('DELETE FROM reporting_system_entities WHERE id=?')->execute([$pair['source_id']]);
            foreach($preview['settings'] as $setting){
                if($setting['old']==='public_home.organization_id')$pdo->prepare('UPDATE app_settings SET setting_value=?,updated_by=?,updated_at=NOW() WHERE setting_key=?')->execute([(string)$destinationId,Auth::user()['id'],$setting['old']]);
                elseif($setting['keep_destination'])$pdo->prepare('DELETE FROM app_settings WHERE setting_key=?')->execute([$setting['old']]);
                else $pdo->prepare('UPDATE app_settings SET setting_key=?,updated_by=?,updated_at=NOW() WHERE setting_key=?')->execute([$setting['new'],Auth::user()['id'],$setting['old']]);
            }
            $pdo->prepare('UPDATE organizations SET is_active=0,updated_at=NOW() WHERE id=?')->execute([$sourceId]);
            Audit::log('admin.organization_transferred','organization',$sourceId,['source_name'=>$preview['source']['name'],'destination_id'=>$destinationId,'destination_name'=>$preview['destination']['name'],'reason'=>$reason,'moved_rows'=>$preview['rows'],'duplicate_links'=>$preview['duplicates'],'reporting_identity_merges'=>$preview['entityMerges'],'source_deleted'=>false]);
            if($agencyRoles){$existing=[];foreach($agencyRoles as $row){$u=(int)$row['user_id'];if(!array_key_exists($u,$existing)){$q=$pdo->prepare('SELECT 1 FROM agency_user_roles WHERE user_id=? AND organization_id=? LIMIT 1');$q->execute([$u,$destinationId]);$existing[$u]=(bool)$q->fetchColumn();}if(!$existing[$u])$pdo->prepare('INSERT IGNORE INTO agency_user_roles(user_id,organization_id,role_id,updated_by,updated_at) VALUES(?,?,?,?,NOW())')->execute([$u,$destinationId,$row['role_id'],Auth::realUser()['id']]);}}
            $pdo->commit();return $preview;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($error instanceof \PDOException&&in_array((int)($error->errorInfo[1]??0),[1062,1451,1452],true))throw new HttpException(409,'A linked record conflicts with this transfer. Nothing was moved. Refresh the preview and resolve the conflicting settings first.');throw $error;}
    }
}
