CREATE TABLE IF NOT EXISTS cocorahs_stations (
 station_number VARCHAR(40) PRIMARY KEY,
 station_name VARCHAR(190) NOT NULL,
 state_code CHAR(2) NOT NULL,
 county_code VARCHAR(8) NOT NULL,
 is_monitored TINYINT(1) NOT NULL DEFAULT 0,
 latest_observed_at DATETIME NULL,
 last_discovered_at DATETIME NOT NULL,
 INDEX cocorahs_station_region(state_code,county_code,is_monitored)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO cocorahs_stations(station_number,station_name,state_code,county_code,is_monitored,latest_observed_at,last_discovered_at)
SELECT o.station_number,MAX(o.station_name),MAX(o.state_code),MAX(o.county_code),1,MAX(o.observed_at),NOW()
FROM cocorahs_observations o GROUP BY o.station_number
ON DUPLICATE KEY UPDATE station_number=VALUES(station_number);
