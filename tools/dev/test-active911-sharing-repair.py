from pathlib import Path
import sqlite3
root = Path(__file__).resolve().parents[2]
p = sqlite3.connect(':memory:')
p.create_function('NOW',0,lambda:'2026-10-07 02:00:00')
p.executescript("""
CREATE TABLE incidents(id INTEGER PRIMARY KEY,organization_id INTEGER,created_by INTEGER,created_at TEXT,is_restricted INTEGER,voided_at TEXT);
CREATE TABLE organizations(id INTEGER PRIMARY KEY,is_active INTEGER);
CREATE TABLE agency_relationships(owner_organization_id INTEGER,partner_organization_id INTEGER,default_access_level TEXT,automatic_share INTEGER,is_active INTEGER,starts_at TEXT,ends_at TEXT,allows_restricted INTEGER);
CREATE TABLE cad_provider_profiles(id INTEGER PRIMARY KEY,provider_key TEXT);
CREATE TABLE cad_events(id INTEGER PRIMARY KEY,provider_profile_id INTEGER);
CREATE TABLE cad_incident_links(incident_id INTEGER,cad_event_id INTEGER,unlinked_at TEXT);
CREATE TABLE incident_shares(incident_id INTEGER,organization_id INTEGER,access_level TEXT,share_source TEXT,reason TEXT,shared_by INTEGER,shared_at TEXT,updated_at TEXT,revoked_at TEXT,expires_at TEXT,UNIQUE(incident_id,organization_id));
INSERT INTO organizations VALUES(1,1),(2,1),(3,0);
INSERT INTO cad_provider_profiles VALUES(1,'active911'),(2,'other');
INSERT INTO cad_events VALUES(1,1),(2,2);
INSERT INTO agency_relationships VALUES(1,2,'participate',1,1,'2026-09-28',NULL,0),(1,3,'view',1,1,NULL,NULL,1);
""")
for i in range(1,14):
    p.execute('INSERT INTO incidents VALUES(?,1,7,?,0,NULL)',(i,'2026-10-06'))
    p.execute('INSERT INTO cad_incident_links VALUES(?,1,NULL)',(i,))
p.executescript("""
UPDATE incidents SET is_restricted=1 WHERE id=2;
UPDATE incidents SET voided_at='2026-10-06' WHERE id=3;
UPDATE cad_incident_links SET unlinked_at='2026-10-06' WHERE incident_id=4;
UPDATE cad_incident_links SET cad_event_id=2 WHERE incident_id=5;
UPDATE incidents SET created_at='2026-09-01' WHERE id=6;
INSERT INTO incident_shares VALUES(7,2,'collaborate','manual','keep',7,'old','old',NULL,NULL),(8,2,'view','manual','revoked',7,'old','old','2026-10-06',NULL),(9,2,'view','manual','expired',7,'old','old',NULL,'2026-10-01');
INSERT INTO cad_incident_links VALUES(1,1,NULL);
""")
sql=(root/'modules/active911-cad/migrations/013_repair_automatic_incident_sharing.sql').read_text()
# SQLite equivalent of the MySQL no-op duplicate handler; all selection logic is unchanged.
sql=sql.replace('ON DUPLICATE KEY UPDATE incident_id=VALUES(incident_id)','ON CONFLICT(incident_id,organization_id) DO NOTHING')
p.executescript(sql)
rows=p.execute('SELECT incident_id,organization_id,access_level,share_source,reason,revoked_at,expires_at FROM incident_shares ORDER BY incident_id').fetchall()
assert [r[0] for r in rows]==[1,7,8,9,10,11,12,13],rows
assert all(r[1]==2 for r in rows),'Inactive agency must be skipped'
assert rows[0][2]=='participate' and rows[0][3]=='agency_relationship'
assert rows[1][2:5]==('collaborate','manual','keep')
assert rows[2][5]=='2026-10-06' and rows[3][6]=='2026-10-01'
p.executescript(sql)
assert p.execute('SELECT incident_id,organization_id,access_level,share_source,reason,revoked_at,expires_at FROM incident_shares ORDER BY incident_id').fetchall()==rows
# Relationships that are disabled, ended, or not automatic must grant nothing.
for field,value in [('automatic_share',0),('is_active',0),('ends_at','2026-10-01')]:
    p.execute('DELETE FROM incident_shares WHERE share_source=?',('agency_relationship',))
    p.execute('UPDATE agency_relationships SET automatic_share=1,is_active=1,ends_at=NULL')
    p.execute(f'UPDATE agency_relationships SET {field}=?',(value,))
    p.executescript(sql)
    assert p.execute("SELECT COUNT(*) FROM incident_shares WHERE share_source='agency_relationship'").fetchone()[0]==0
# Explicit restricted permission permits the otherwise skipped restricted incident.
p.execute('UPDATE agency_relationships SET automatic_share=1,is_active=1,ends_at=NULL,allows_restricted=1')
p.executescript(sql)
assert p.execute('SELECT access_level FROM incident_shares WHERE incident_id=2 AND organization_id=2').fetchone()[0]=='participate'
for path,call in [('modules/active911-cad/src/Active911Importer.php','IncidentSharing::applyAutomatic($incident,$organizationId,false,$user);'),('modules/active911-cad/src/Controllers/CadController.php','IncidentSharing::applyAutomatic($incidentId,$organization,false,$user);')]:
    text=(root/path).read_bytes().decode("latin-1")
    assert text.count(call)==1
    assert text.rfind('beginTransaction()',0,text.index(call))>=0
    assert text.index(call)<text.index('$pdo->commit()',text.index(call))
print('PASS repair eligibility, duplicate links, repeat execution, manual/revoked/expired access, inactive recipients, restricted rules, relationship dates and both creation transaction hooks')
