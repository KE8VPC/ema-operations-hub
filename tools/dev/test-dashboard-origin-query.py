from pathlib import Path
import re,sqlite3
root=Path(__file__).resolve().parents[2]
text=(root/'app/Controllers/HomeController.php').read_bytes().decode('latin-1')
sql=re.search(r'prepare\("(SELECT \* FROM \(SELECT a.content.*?)"\)',text).group(1).replace('$visible','i.organization_id=1 AND i.voided_at IS NULL')
p=sqlite3.connect(':memory:')
p.executescript("""
CREATE TABLE incidents(id INTEGER,organization_id INTEGER,is_restricted INTEGER,incident_number TEXT,name TEXT,created_by INTEGER,created_at TEXT,description TEXT,voided_at TEXT);
CREATE TABLE users(id INTEGER,name TEXT);
CREATE TABLE incident_activity(content TEXT,activity_type TEXT,created_at TEXT,created_by INTEGER,incident_id INTEGER);
CREATE TABLE event_outbox(id INTEGER,event_type TEXT,entity_type TEXT,entity_id INTEGER,payload TEXT);
INSERT INTO users VALUES(1,'Mike Beam');
INSERT INTO incidents VALUES(1,1,0,'INC-1','Call',1,'2026-10-06 12:00:00','Dispatch',NULL),(2,2,0,'INC-2','Hidden',1,'2026-10-06 15:00:00','Dispatch',NULL);
INSERT INTO event_outbox VALUES(1,'incident.created','incident',1,'{"source":"active911_auto"}'),(2,'incident.created','incident',1,'{"source":"reviewed_active911"}'),(3,'incident.updated','incident',1,'{}');
INSERT INTO incident_activity VALUES('Note one','Operational Note','2026-10-06 13:00:00',1,1),('Note two','Operational Note','2026-10-06 14:00:00',1,1);
""")
p.row_factory=sqlite3.Row
rows=p.execute(sql).fetchall()
assert len(rows)==3
assert all(r['incident_id']==1 for r in rows)
assert rows[2]['creation_payload']=='{"source":"active911_auto"}'
assert rows[0]['creation_payload'] is None
print('Dashboard UNION query passed: three entries, scoped incidents, original creation event, no duplicate rows.')
