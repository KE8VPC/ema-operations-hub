SET @upload_caption_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='uploads' AND COLUMN_NAME='caption');
SET @upload_caption_sql=IF(@upload_caption_exists=0,'ALTER TABLE uploads ADD COLUMN caption VARCHAR(500) NULL AFTER sha256','SELECT 1');
PREPARE upload_caption_statement FROM @upload_caption_sql;
EXECUTE upload_caption_statement;
DEALLOCATE PREPARE upload_caption_statement;
SET @upload_media_kind_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='uploads' AND COLUMN_NAME='media_kind');
SET @upload_media_kind_sql=IF(@upload_media_kind_exists=0,'ALTER TABLE uploads ADD COLUMN media_kind VARCHAR(20) NOT NULL DEFAULT ''document'' AFTER caption, ADD INDEX uploads_media_kind_idx(incident_id,media_kind)','SELECT 1');
PREPARE upload_media_kind_statement FROM @upload_media_kind_sql;
EXECUTE upload_media_kind_statement;
DEALLOCATE PREPARE upload_media_kind_statement;
UPDATE uploads SET media_kind=CASE WHEN mime_type IN('image/jpeg','image/png') THEN 'image' WHEN mime_type='video/mp4' THEN 'video' ELSE 'document' END WHERE media_kind='document';
INSERT IGNORE INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at) VALUES
('1.3.5','Incident Media and Offline Location Resilience','Adds protected MP4 incident media, printable incident photos, upload-limit diagnostics, and explicit GPS/EXIF location provenance.','released','2026-08-30','Protected MP4 uploads and playback\nIncident photos in printable reports\nAttachment captions and media classification\nDamage Assessment GPS and JPEG EXIF provenance','Mobile print readiness\nOffline GPS diagnostics\nMedia-aware incident attachment layout','Incident print reports now include attached photos','MP4 files require MIME and container-signature validation. Protected playback enforces incident access and byte-range responses.',1,1,NOW(),NOW());
