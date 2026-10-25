#!/usr/bin/env python3
"""Build the immutable weather reference catalog from reviewed JSON inputs."""
from __future__ import annotations

import hashlib
import json
import os
import shutil
import sqlite3
import tempfile
from datetime import datetime, timezone
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
SOURCE = ROOT / "modules/weather/data/nws-county-areas-oh.json"
TARGET = ROOT / "modules/weather/data/weather-resources.sqlite"


def build(source: Path = SOURCE, target: Path = TARGET) -> int:
    raw = source.read_bytes()
    data = json.loads(raw)
    if data.get("state") != "OH" or not isinstance(data.get("areas"), list):
        raise ValueError("Expected the reviewed Ohio NWS county list.")
    seen: set[str] = set()
    records: list[tuple[str, str, str, str, str, str]] = []
    for area in data["areas"]:
        if not isinstance(area, dict):
            raise ValueError("Invalid area record.")
        area_id = str(area.get("id", "")).strip().upper()
        name = str(area.get("name", "")).strip()
        if area.get("type") != "County" or len(area_id) != 6 or not area_id.startswith("OHC") or not area_id[3:].isdigit() or not name:
            raise ValueError(f"Invalid Ohio county record: {area!r}")
        if area_id in seen:
            raise ValueError(f"Duplicate NWS identifier: {area_id}")
        seen.add(area_id)
        records.append(("OH", area_id, name, "County", str(data["source"]["url"]), str(data["source"].get("effective_date", ""))))
    if not records:
        raise ValueError("Refusing to build an empty catalog.")

    target.parent.mkdir(parents=True, exist_ok=True)
    fd, temporary_name = tempfile.mkstemp(prefix="weather-resources-", suffix=".sqlite", dir=target.parent)
    os.close(fd)
    temporary = Path(temporary_name)
    try:
        db = sqlite3.connect(temporary)
        try:
            db.executescript("""
                PRAGMA journal_mode=DELETE;
                PRAGMA synchronous=FULL;
                CREATE TABLE catalog_meta (key TEXT PRIMARY KEY, value TEXT NOT NULL);
                CREATE TABLE nws_alert_areas (
                    state_code TEXT NOT NULL,
                    area_id TEXT NOT NULL,
                    area_name TEXT NOT NULL,
                    area_type TEXT NOT NULL CHECK (area_type = 'County'),
                    source_url TEXT NOT NULL,
                    source_effective_date TEXT NOT NULL,
                    PRIMARY KEY (state_code, area_id)
                ) WITHOUT ROWID;
                CREATE INDEX nws_alert_areas_name ON nws_alert_areas(state_code, area_name);
            """)
            db.executemany("INSERT INTO nws_alert_areas VALUES (?, ?, ?, ?, ?, ?)", records)
            metadata = {
                "catalog_version": "1",
                "built_at_utc": datetime.now(timezone.utc).isoformat(timespec="seconds"),
                "source_file": SOURCE.relative_to(ROOT).as_posix(),
                "source_sha256": hashlib.sha256(raw).hexdigest(),
                "record_count": str(len(records)),
            }
            db.executemany("INSERT INTO catalog_meta(key, value) VALUES (?, ?)", metadata.items())
            result = db.execute("PRAGMA integrity_check").fetchone()[0]
            if result != "ok":
                raise RuntimeError(f"SQLite integrity check failed: {result}")
            db.commit()
        finally:
            db.close()
        try:
            os.replace(temporary, target)
        except OSError:
            # Some Windows sandbox volumes deny atomic rename; preserve the completed DB bytes.
            shutil.copyfile(temporary, target)
    finally:
        temporary.unlink(missing_ok=True)
    return len(records)


if __name__ == "__main__":
    count = build()
    print(f"CATALOG={TARGET}")
    print(f"RECORDS={count}")
    print(f"SHA256={hashlib.sha256(TARGET.read_bytes()).hexdigest()}")
