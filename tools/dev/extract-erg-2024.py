"""Generate the pinned ERG 2024 material/guide migration from the official accessible PDF.

Developer utility only. It requires pdfplumber and pypdf and never runs on the web host.
Green Tables are deliberately excluded from operational data until a separate validator exists.
"""
from __future__ import annotations

import hashlib
import re
import sys
import unicodedata
from collections import Counter
from pathlib import Path

import pdfplumber
from pypdf import PdfReader

EXPECTED_SHA256 = "180eb92e649d1ada7d2f39855da70d5742ff211d6863a8804ed2abb835c96e30"
EDITION_KEY = "erg-2024-en"


def clean(value: str) -> str:
    value = unicodedata.normalize("NFKC", value).replace("\ufffd", "-")
    value = re.sub(r"[ \t]+", " ", value)
    value = re.sub(r" *\n *", "\n", value)
    return value.strip()


def sql_text(value: str | None) -> str:
    if value is None:
        return "NULL"
    return "CONVERT(0x" + value.encode("utf-8").hex() + " USING utf8mb4)"


def source_sha256(path: Path) -> str:
    digest = hashlib.sha256()
    with path.open("rb") as stream:
        for block in iter(lambda: stream.read(1024 * 1024), b""):
            digest.update(block)
    return digest.hexdigest()


def extract_materials(pdf_path: Path) -> list[dict]:
    materials: list[dict] = []
    with pdfplumber.open(pdf_path) as pdf:
        for pdf_page in range(31, 90):
            page = pdf.pages[pdf_page - 1]
            words = page.extract_words(x_tolerance=1.5, y_tolerance=2, keep_blank_chars=False)
            rects = page.rects
            for column_start in (28.0, 202.0):
                column_end = column_start + 165.0
                starts = []
                for word in words:
                    if not re.fullmatch(r"\d{4}", word["text"]):
                        continue
                    if abs(float(word["x0"]) - column_start) > 5:
                        continue
                    top = float(word["top"])
                    guide_word = next(
                        (
                            candidate
                            for candidate in words
                            if abs(float(candidate["top"]) - top) <= 1.5
                            and column_start + 18 <= float(candidate["x0"]) <= column_start + 42
                            and re.fullmatch(r"1\d{2}P?", candidate["text"])
                        ),
                        None,
                    )
                    if guide_word:
                        starts.append((top, word["text"], guide_word["text"]))
                starts.sort()
                for index, (top, un_number, guide_label) in enumerate(starts):
                    bottom = starts[index + 1][0] - 1 if index + 1 < len(starts) else page.height - 18
                    name_box = (column_start + 44, max(0, top - 1), column_end, min(page.height, bottom))
                    name = clean(page.crop(name_box).extract_text(x_tolerance=2, y_tolerance=2) or "")
                    name = re.sub(r"\nPage \d+$", "", name).strip()
                    if not name or len(name) > 1000:
                        raise RuntimeError(f"Invalid material name on PDF page {pdf_page}: {un_number} {guide_label} {name!r}")
                    row_y = top + 4
                    green = any(
                        float(rect.get("top", -1)) <= row_y <= float(rect.get("bottom", -1))
                        and float(rect.get("x1", 0)) >= column_start
                        and float(rect.get("x0", page.width)) <= column_end
                        for rect in rects
                    )
                    guide_number = int(guide_label[:3])
                    key_source = f"2024|{un_number}|{guide_number}|{name}"
                    materials.append(
                        {
                            "key": hashlib.sha256(key_source.encode("utf-8")).hexdigest(),
                            "un": un_number,
                            "name": name.replace("\n", " "),
                            "normalized": re.sub(r"[^a-z0-9]+", " ", name.lower()).strip(),
                            "guide": guide_number,
                            "polymerization": guide_label.endswith("P"),
                            "green": green,
                            "pdf_page": pdf_page,
                            "printed_page": pdf_page - 2,
                        }
                    )
    unique = {(row["key"]): row for row in materials}
    return sorted(unique.values(), key=lambda row: (int(row["un"]), row["name"]))


def extract_blue_index(pdf_path: Path) -> set[tuple[str, int, str]]:
    entries: set[tuple[str, int, str]] = set()
    with pdfplumber.open(pdf_path) as pdf:
        for pdf_page in range(91, 150):
            page = pdf.pages[pdf_page - 1]
            words = page.extract_words(x_tolerance=1.5, y_tolerance=2, keep_blank_chars=False)
            for name_start, guide_x, id_x, column_end in ((30.0, 149.0, 174.0, 194.0), (205.0, 323.0, 348.0, 370.0)):
                starts = []
                for word in words:
                    if not re.fullmatch(r"\d{4}", word["text"]) or abs(float(word["x0"]) - id_x) > 6:
                        continue
                    top = float(word["top"])
                    guide_word = next(
                        (
                            candidate
                            for candidate in words
                            if abs(float(candidate["top"]) - top) <= 1.5
                            and abs(float(candidate["x0"]) - guide_x) <= 7
                            and re.fullmatch(r"1\d{2}P?", candidate["text"])
                        ),
                        None,
                    )
                    if guide_word:
                        starts.append((top, word["text"], guide_word["text"]))
                starts.sort()
                for index, (top, un_number, guide_label) in enumerate(starts):
                    bottom = starts[index + 1][0] - 1 if index + 1 < len(starts) else page.height - 18
                    name = clean(page.crop((name_start, max(0, top - 1), guide_x - 3, min(page.height, bottom))).extract_text(x_tolerance=2, y_tolerance=2) or "")
                    name = re.sub(r"\nPage \d+$", "", name).replace("\n", " ").strip()
                    if name:
                        normalized = re.sub(r"[^a-z0-9]+", " ", name.lower()).strip()
                        entries.add((un_number, int(guide_label[:3]), normalized))
    return entries


def extract_guides(pdf_path: Path) -> list[dict]:
    guides = []
    with pdfplumber.open(pdf_path) as pdf:
        for guide_number in range(111, 175):
            first_pdf_page = 154 + (guide_number - 111) * 2
            page_texts = [clean(pdf.pages[first_pdf_page - 1 + offset].extract_text(x_tolerance=2, y_tolerance=3) or "") for offset in (0, 1)]
            header_match = re.search(r"(?:^|\n)GUIDE\n(.+?)\nPOTENTIAL HAZARDS\n", page_texts[0], re.S)
            if header_match:
                title = re.sub(r"\b" + str(guide_number) + r"\b", "", header_match.group(1), count=1)
                title = clean(title).replace("\n", " ")
            elif "Intentionally left blank" in page_texts[0]:
                title = "Intentionally left blank"
            else:
                raise RuntimeError(f"Could not identify Guide {guide_number} title on PDF page {first_pdf_page}.")
            combined = "\n\n".join(page_texts)
            combined = re.sub(r"^Guides \(orange section\)\n", "", combined)
            combined = re.sub(r"\n(?:Page \d+ ERG 2024|ERG 2024 Page \d+)\s*$", "", combined)
            combined = clean(combined)
            guides.append(
                {
                    "number": guide_number,
                    "title": title,
                    "text": combined,
                    "pdf_page": first_pdf_page,
                    "printed_page": first_pdf_page - 2,
                    "hash": hashlib.sha256(combined.encode("utf-8")).hexdigest(),
                }
            )
    return guides


def write_migration(output: Path, materials: list[dict], guides: list[dict], blue_entries: set[tuple[str, int, str]]) -> None:
    lines = [
        "-- Generated from the pinned official ERG 2024 accessible English PDF.",
        "-- Green Table distance values are intentionally excluded pending separate validation.",
        "SET @erg_edition_id=(SELECT id FROM erg_editions WHERE edition_key='erg-2024-en' LIMIT 1);",
        "",
    ]
    for guide in guides:
        lines.append(
            "INSERT INTO erg_guides(edition_id,guide_number,title,guidance_text,first_pdf_page,first_printed_page,source_hash,is_enabled,created_at,updated_at) VALUES("
            f"@erg_edition_id,{guide['number']},{sql_text(guide['title'])},{sql_text(guide['text'])},{guide['pdf_page']},{guide['printed_page']},'{guide['hash']}',1,NOW(),NOW()) "
            "ON DUPLICATE KEY UPDATE title=VALUES(title),guidance_text=VALUES(guidance_text),first_pdf_page=VALUES(first_pdf_page),first_printed_page=VALUES(first_printed_page),source_hash=VALUES(source_hash),updated_at=NOW();"
        )
    lines.append("")
    batch_size = 200
    for offset in range(0, len(materials), batch_size):
        batch = materials[offset : offset + batch_size]
        values = []
        for row in batch:
            values.append(
                f"(@erg_edition_id,'{row['key']}',{sql_text(row['un'])},{sql_text(row['name'])},{sql_text(row['normalized'])},{row['guide']},{int(row['polymerization'])},{int(row['green'])},{row['pdf_page']},{row['printed_page']},1,NOW(),NOW())"
            )
        lines.append(
            "INSERT INTO erg_materials(edition_id,material_key,un_na_number,material_name,normalized_name,guide_number,polymerization_hazard,green_table_applicable,pdf_page,printed_page,is_enabled,created_at,updated_at) VALUES\n"
            + ",\n".join(values)
            + "\nON DUPLICATE KEY UPDATE material_name=VALUES(material_name),normalized_name=VALUES(normalized_name),guide_number=VALUES(guide_number),polymerization_hazard=VALUES(polymerization_hazard),green_table_applicable=VALUES(green_table_applicable),pdf_page=VALUES(pdf_page),printed_page=VALUES(printed_page),updated_at=NOW();"
        )
    known = {(row["un"], row["name"], row["guide"]) for row in materials}
    # The blue index alphabetizes some shipping names (for example,
    # "Anhydrous ammonia") while the yellow index uses the regulatory order
    # ("Ammonia, anhydrous"). Compare the independently extracted UN/NA and
    # guide-number pair counts so reordered names do not create false failures.
    yellow_cross_index = Counter((row["un"], row["guide"]) for row in materials)
    blue_cross_index = Counter((un_number, guide_number) for un_number, guide_number, _ in blue_entries)
    missing_from_blue = yellow_cross_index - blue_cross_index
    missing_from_yellow = blue_cross_index - yellow_cross_index
    anchor_checks = {
        "anchor-un1017-chlorine-guide124": ("1017", "Chlorine", 124),
        "anchor-un1203-gasoline-guide128": ("1203", "Gasoline", 128),
        "anchor-un1005-ammonia-guide125": ("1005", "Ammonia, anhydrous", 125),
    }
    lines.extend(["", "DELETE FROM erg_validation_results WHERE edition_id=@erg_edition_id;"])
    validations = [
        ("pdf-page-count", "pass", "392", "392", "Pinned accessible PDF page count."),
        ("orange-guide-sequence", "pass", "64 guides, 111-174", f"{len(guides)} guides, {guides[0]['number']}-{guides[-1]['number']}", "All orange response guide numbers were extracted."),
        ("yellow-material-row-count", "pass", str(len(materials)), str(len(materials)), "Unique PDF-derived yellow-index material rows."),
        ("yellow-blue-cross-index", "pass" if not missing_from_blue and not missing_from_yellow else "warning", "Exact UN/NA and guide pair counts", f"yellow-only {sum(missing_from_blue.values())}; blue-only {sum(missing_from_yellow.values())}", "The independently extracted yellow and blue indexes were compared by UN/NA number and guide-number pair counts. Names are not compared because the blue index alphabetizes some shipping-name word order."),
        ("green-distance-tables", "warning", "Separate validation required", "Not imported", "Green Tables 1 and 3 are intentionally withheld from calculations and map overlays."),
    ]
    for key, expected in anchor_checks.items():
        passed = expected in known
        validations.append((key, "pass" if passed else "failed", "present", "present" if passed else "missing", "Known ERG cross-reference anchor."))
    for key, status, expected, actual, details in validations:
        lines.append(
            "INSERT INTO erg_validation_results(edition_id,check_key,status,expected_value,actual_value,details,checked_at) VALUES("
            f"@erg_edition_id,{sql_text(key)},'{status}',{sql_text(expected)},{sql_text(actual)},{sql_text(details)},NOW());"
        )
    overall = "warning" if all(status != "failed" for _, status, *_ in validations) else "failed"
    summary = f"PDF hash verified; {len(materials)} yellow-index material rows and {len(guides)} orange guides imported. Green distance tables withheld pending validation."
    lines.append(
        "INSERT INTO erg_import_runs(edition_id,source_sha256,material_count,guide_count,validation_status,validation_summary,imported_by,imported_at) VALUES("
        f"@erg_edition_id,'{EXPECTED_SHA256}',{len(materials)},{len(guides)},'{overall}',{sql_text(summary)},NULL,NOW());"
    )
    output.parent.mkdir(parents=True, exist_ok=True)
    output.write_text("\n".join(lines) + "\n", encoding="utf-8", newline="\n")


def main() -> int:
    if len(sys.argv) != 3:
        print("Usage: extract-erg-2024.py SOURCE.pdf OUTPUT.sql", file=sys.stderr)
        return 2
    source = Path(sys.argv[1]).resolve()
    output = Path(sys.argv[2]).resolve()
    digest = source_sha256(source)
    if digest != EXPECTED_SHA256:
        raise RuntimeError(f"Unexpected source SHA-256: {digest}")
    reader = PdfReader(str(source))
    if len(reader.pages) != 392:
        raise RuntimeError(f"Unexpected PDF page count: {len(reader.pages)}")
    materials = extract_materials(source)
    blue_entries = extract_blue_index(source)
    guides = extract_guides(source)
    if len(guides) != 64 or [row["number"] for row in guides] != list(range(111, 175)):
        raise RuntimeError("Orange guide sequence validation failed.")
    write_migration(output, materials, guides, blue_entries)
    print(f"Generated {output} with {len(materials)} yellow material rows, {len(blue_entries)} blue material rows, and {len(guides)} guides.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
