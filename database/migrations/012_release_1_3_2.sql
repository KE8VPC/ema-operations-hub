CREATE TABLE IF NOT EXISTS incident_response_categories (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(60) NOT NULL UNIQUE,
  color VARCHAR(20) NOT NULL DEFAULT '#6c757d',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  sort_order INT NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO incident_response_categories(name,color,sort_order) VALUES
('Primary Response','#dc3545',10),('Automatic Aid','#fd7e14',20),('Mutual Aid','#ffc107',30),
('Specialty Team','#6f42c1',40),('CERT','#0dcaf0',50),('Mass Care','#20c997',60),
('Shelter','#198754',70),('Public Health','#198754',80),('Law Enforcement','#212529',90),
('Public Works','#6c757d',100),('Utility','#ffc107',110),('Communications','#0d6efd',120),
('Volunteer Support','#20c997',130),('Countywide Alert','#dc3545',140),
('Recovery Support','#6f42c1',150),('Other','#6c757d',999);

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.2','Pager Audio and Session Stabilization','Improves configurable incident defaults, printable reports, Pager Audio administration, and activity-based sessions.','ready_for_testing',NULL,
'Editable Pager Audio response categories\nProvider-neutral shared-hosting guidance\nPrintable incident and EOC links open in a new tab',
'Consolidated responsive navigation groups administration and system tools by purpose\nIncident configuration is linked directly from Pager Audio rules\nPager Audio importer wording now distinguishes importer state from scheduling\nSession activity survives secure periodic session ID rotation',
'Corrected active sessions being rejected when the PHP session ID rotated\nProtected incident classifications and response categories while referenced by Pager Audio rules',
'Activity-based idle timeout remains fail-closed through the registered-session ledger\nConfiguration deletion is blocked while operational records reference a value',0,1,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),updated_at=NOW();
