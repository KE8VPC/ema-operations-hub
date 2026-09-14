CREATE TABLE IF NOT EXISTS pager_audio_removed_entries (
 audio_id BIGINT UNSIGNED NOT NULL PRIMARY KEY,
 removed_by BIGINT UNSIGNED NULL,
 removed_at DATETIME NOT NULL,
 INDEX pager_removed_at_idx(removed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
