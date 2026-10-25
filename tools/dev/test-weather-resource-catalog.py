#!/usr/bin/env python3
"""Offline validation for the bundled Weather reference catalog."""
from __future__ import annotations

import importlib.util
import json
import sqlite3
import tempfile
import unittest
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
spec = importlib.util.spec_from_file_location("build_weather_catalog", ROOT / "tools/dev/build-weather-resource-catalog.py")
builder = importlib.util.module_from_spec(spec)
assert spec and spec.loader
spec.loader.exec_module(builder)


class WeatherResourceCatalogTest(unittest.TestCase):
    def test_build_is_complete_unique_and_read_only_compatible(self) -> None:
        source = ROOT / "modules/weather/data/nws-county-areas-oh.json"
        data = json.loads(source.read_text(encoding="utf-8"))
        with tempfile.TemporaryDirectory() as folder:
            target = Path(folder) / "weather-resources.sqlite"
            count = builder.build(source, target)
            self.assertEqual(count, len(data["areas"]))
            db = sqlite3.connect(f"file:{target.as_posix()}?mode=ro", uri=True)
            try:
                self.assertEqual(db.execute("PRAGMA integrity_check").fetchone()[0], "ok")
                self.assertEqual(db.execute("SELECT COUNT(*) FROM nws_alert_areas").fetchone()[0], count)
                self.assertEqual(db.execute("SELECT COUNT(DISTINCT area_id) FROM nws_alert_areas").fetchone()[0], count)
                self.assertEqual(db.execute("SELECT COUNT(*) FROM nws_alert_areas WHERE state_code <> 'OH' OR area_type <> 'County'").fetchone()[0], 0)
                self.assertEqual(db.execute("SELECT area_name FROM nws_alert_areas WHERE area_id='OHC011'").fetchone()[0], "Auglaize")
                metadata = dict(db.execute("SELECT key, value FROM catalog_meta"))
                self.assertEqual(metadata["record_count"], str(count))
                self.assertEqual(metadata["source_sha256"], builder.hashlib.sha256(source.read_bytes()).hexdigest())
                with self.assertRaises(sqlite3.OperationalError):
                    db.execute("DELETE FROM nws_alert_areas")
            finally:
                db.close()

    def test_rejects_duplicate_or_invalid_codes(self) -> None:
        with tempfile.TemporaryDirectory() as folder:
            root = Path(folder)
            source = root / "bad.json"
            target = root / "bad.sqlite"
            source.write_text(json.dumps({"state": "OH", "source": {"url": "https://example.invalid", "effective_date": ""}, "areas": [
                {"id": "OHC001", "name": "Adams", "type": "County"},
                {"id": "OHC001", "name": "Duplicate", "type": "County"},
            ]}), encoding="utf-8")
            with self.assertRaisesRegex(ValueError, "Duplicate"):
                builder.build(source, target)
            self.assertFalse(target.exists())


if __name__ == "__main__":
    unittest.main(verbosity=2)
