CREATE TABLE IF NOT EXISTS erg_green_table1_groups (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_id BIGINT UNSIGNED NOT NULL,
 row_key CHAR(64) NOT NULL,
 un_na_numbers VARCHAR(250) NOT NULL,
 guide_numbers VARCHAR(250) NOT NULL,
 material_names TEXT NOT NULL,
 condition_note VARCHAR(250) NULL,
 small_isolate_m INT UNSIGNED NOT NULL,
 small_isolate_ft INT UNSIGNED NOT NULL,
 small_day_km DECIMAL(6,1) NOT NULL,
 small_day_mi DECIMAL(6,1) NOT NULL,
 small_night_km DECIMAL(6,1) NOT NULL,
 small_night_mi DECIMAL(6,1) NOT NULL,
 large_isolate_m INT UNSIGNED NULL,
 large_isolate_ft INT UNSIGNED NULL,
 large_day_km DECIMAL(6,1) NULL,
 large_day_mi DECIMAL(6,1) NULL,
 large_night_km DECIMAL(6,1) NULL,
 large_night_mi DECIMAL(6,1) NULL,
 large_refer_table3 TINYINT(1) NOT NULL DEFAULT 0,
 has_plus_distance TINYINT(1) NOT NULL DEFAULT 0,
 pdf_page SMALLINT UNSIGNED NOT NULL,
 printed_page SMALLINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 UNIQUE KEY erg_green_t1_edition_row_uq(edition_id,row_key),
 CONSTRAINT erg_green_t1_edition_fk FOREIGN KEY(edition_id) REFERENCES erg_editions(id) ON DELETE CASCADE,
 INDEX erg_green_t1_un_idx(un_na_numbers),
 INDEX erg_green_t1_guide_idx(guide_numbers)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS erg_green_table3_rows (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_id BIGINT UNSIGNED NOT NULL,
 row_key CHAR(64) NOT NULL,
 un_na_numbers VARCHAR(250) NOT NULL,
 material_names TEXT NOT NULL,
 container_description VARCHAR(500) NOT NULL,
 isolate_m INT UNSIGNED NOT NULL,
 isolate_ft INT UNSIGNED NOT NULL,
 day_low_km DECIMAL(6,1) NOT NULL,
 day_low_mi DECIMAL(6,1) NOT NULL,
 day_moderate_km DECIMAL(6,1) NOT NULL,
 day_moderate_mi DECIMAL(6,1) NOT NULL,
 day_high_km DECIMAL(6,1) NOT NULL,
 day_high_mi DECIMAL(6,1) NOT NULL,
 night_low_km DECIMAL(6,1) NOT NULL,
 night_low_mi DECIMAL(6,1) NOT NULL,
 night_moderate_km DECIMAL(6,1) NOT NULL,
 night_moderate_mi DECIMAL(6,1) NOT NULL,
 night_high_km DECIMAL(6,1) NOT NULL,
 night_high_mi DECIMAL(6,1) NOT NULL,
 has_plus_distance TINYINT(1) NOT NULL DEFAULT 0,
 pdf_page SMALLINT UNSIGNED NOT NULL,
 printed_page SMALLINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 UNIQUE KEY erg_green_t3_edition_row_uq(edition_id,row_key),
 CONSTRAINT erg_green_t3_edition_fk FOREIGN KEY(edition_id) REFERENCES erg_editions(id) ON DELETE CASCADE,
 INDEX erg_green_t3_un_idx(un_na_numbers)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS erg_green_reviews (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 edition_id BIGINT UNSIGNED NOT NULL,
 table_key ENUM('table1','table3') NOT NULL,
 review_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'pending',
 review_notes TEXT NULL,
 reviewed_by BIGINT UNSIGNED NULL,
 reviewed_at DATETIME NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY erg_green_review_edition_table_uq(edition_id,table_key),
 CONSTRAINT erg_green_review_edition_fk FOREIGN KEY(edition_id) REFERENCES erg_editions(id) ON DELETE CASCADE,
 CONSTRAINT erg_green_review_user_fk FOREIGN KEY(reviewed_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO erg_green_reviews(edition_id,table_key,review_status,updated_at)
SELECT id,'table1','pending',NOW() FROM erg_editions WHERE edition_key='erg-2024-en'
ON DUPLICATE KEY UPDATE updated_at=VALUES(updated_at);
INSERT INTO erg_green_reviews(edition_id,table_key,review_status,updated_at)
SELECT id,'table3','pending',NOW() FROM erg_editions WHERE edition_key='erg-2024-en'
ON DUPLICATE KEY UPDATE updated_at=VALUES(updated_at);
