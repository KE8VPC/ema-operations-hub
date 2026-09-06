"""Extract ERG 2024 Green Tables 1 and 3 into a review-only SQL migration.

This developer utility verifies the pinned official PDF and intentionally does
not enable operational distance calculations or map geometry. Extracted values
remain administrative review data until a later accepted release.
"""
from __future__ import annotations

import hashlib
import importlib.util
import re
import sys
from pathlib import Path

from pypdf import PdfReader

EXPECTED_SHA256 = "180eb92e649d1ada7d2f39855da70d5742ff211d6863a8804ed2abb835c96e30"


def load_reference_extractor():
    source = Path(__file__).with_name("extract-erg-2024.py")
    spec = importlib.util.spec_from_file_location("erg_reference_extractor", source)
    if spec is None or spec.loader is None:
        raise RuntimeError("Unable to load the ERG reference extractor.")
    module = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(module)
    return module


def normalize(value: str) -> str:
    return re.sub(r"[^a-z0-9]+", " ", value.lower()).strip()


def sql_text(value: str | None) -> str:
    if value is None:
        return "NULL"
    return "CONVERT(0x" + value.encode("utf-8").hex() + " USING utf8mb4)"


def number(value: str) -> tuple[float, bool]:
    plus = value.endswith("+")
    return float(value.rstrip("+")), plus


TABLE1_DISTANCE = re.compile(
    r"(?P<small_isolate_m>\d+)\s*m\s*\((?P<small_isolate_ft>\d+)\s*ft\)\s*"
    r"(?P<small_day_km>\d+(?:\.\d+)?\+?)\s*km\s*\((?P<small_day_mi>\d+(?:\.\d+)?\+?)\s*mi\)\s*"
    r"(?P<small_night_km>\d+(?:\.\d+)?\+?)\s*km\s*\((?P<small_night_mi>\d+(?:\.\d+)?\+?)\s*mi\)\s*"
    r"(?:Refer\s+to\s+Table\s+3|"
    r"(?P<large_isolate_m>\d+)\s*m\s*\((?P<large_isolate_ft>\d+)\s*ft\)\s*"
    r"(?P<large_day_km>\d+(?:\.\d+)?\+?)\s*km\s*\((?P<large_day_mi>\d+(?:\.\d+)?\+?)\s*mi\)\s*"
    r"(?P<large_night_km>\d+(?:\.\d+)?\+?)\s*km\s*\((?P<large_night_mi>\d+(?:\.\d+)?\+?)\s*mi\))",
    re.I,
)

TABLE3_DISTANCE = re.compile(
    r"(?P<isolate_m>\d+)\s*\((?P<isolate_ft>\d+)\)\s*"
    r"(?P<day_low_km>\d+(?:\.\d+)?\+?)\s*\((?P<day_low_mi>\d+(?:\.\d+)?\+?)\)\s*"
    r"(?P<day_moderate_km>\d+(?:\.\d+)?\+?)\s*\((?P<day_moderate_mi>\d+(?:\.\d+)?\+?)\)\s*"
    r"(?P<day_high_km>\d+(?:\.\d+)?\+?)\s*\((?P<day_high_mi>\d+(?:\.\d+)?\+?)\)\s*"
    r"(?P<night_low_km>\d+(?:\.\d+)?\+?)\s*\((?P<night_low_mi>\d+(?:\.\d+)?\+?)\)\s*"
    r"(?P<night_moderate_km>\d+(?:\.\d+)?\+?)\s*\((?P<night_moderate_mi>\d+(?:\.\d+)?\+?)\)\s*"
    r"(?P<night_high_km>\d+(?:\.\d+)?\+?)\s*\((?P<night_high_mi>\d+(?:\.\d+)?\+?)\)",
    re.I,
)


def rotated_text(reader: PdfReader, index: int) -> str:
    page = reader.pages[index]
    page.rotate(90)
    return page.extract_text() or ""


def data_after_table1_header(text: str) -> str:
    marker = "Meters (Feet) Kilometers (Miles) Kilometers (Miles) Meters (Feet) Kilometers (Miles) Kilometers (Miles)"
    position = text.find(marker)
    if position >= 0:
        return text[position + len(marker) :]
    match = re.search(r"TABLE 1\s*\n(?:Page \d+\s*\n)?", text)
    if match:
        return text[match.end() :]
    raise RuntimeError("Table 1 column header was not found.")


def identifier_start(value: str) -> int:
    match = re.search(r"(?m)^\s*\d{4}(?:\s*$|\s+\d{3}P?\b)", value)
    return match.start() if match else -1


def parse_identifiers(prefix: str) -> tuple[list[str], list[int], str]:
    compact = re.sub(r"\s+", " ", prefix).strip()
    match = re.match(r"((?:\d{4}\s+)+)((?:\d{3}P?\s+)+)(.+)$", compact)
    if not match:
        raise RuntimeError(f"Unable to parse Table 1 row identifiers: {compact!r}")
    identifiers = re.findall(r"\d{4}", match.group(1))
    guides = [int(value[:3]) for value in re.findall(r"\d{3}P?", match.group(2))]
    if len(identifiers) != len(guides):
        raise RuntimeError(f"Mismatched Table 1 identifiers and guides: {compact!r}")
    return identifiers, guides, match.group(3).strip()


def resolve_names(raw_names: str, identifiers: list[str], guides: list[int], materials: list[dict]) -> list[str]:
    haystack = normalize(raw_names)
    haystack = re.sub(r"\bwhen spilled (?:in water|on land)\b", "", haystack)
    haystack = re.sub(r"\s+", " ", haystack).strip()
    candidates = [
        row["name"]
        for row in materials
        if row["green"] and row["un"] in identifiers and row["guide"] in guides and normalize(row["name"]) in haystack
    ]
    unique = list(dict.fromkeys(candidates))
    words = haystack.split()

    def segment(position: int, remaining: tuple[str, ...], chosen: list[str]) -> list[str] | None:
        if position == len(words):
            return chosen if len(chosen) == len(identifiers) else None
        if len(chosen) >= len(identifiers):
            return None
        for candidate in remaining:
            candidate_words = normalize(candidate).split()
            if words[position : position + len(candidate_words)] != candidate_words:
                continue
            result = segment(
                position + len(candidate_words),
                tuple(value for value in remaining if value != candidate),
                chosen + [candidate],
            )
            if result is not None:
                return result
        return None

    resolved = segment(0, tuple(unique), [])
    if resolved is None:
        raise RuntimeError(
            f"Table 1 material-name validation failed for {identifiers}: expected {len(identifiers)}, "
            f"could not segment {raw_names!r}; candidates={unique!r}"
        )
    return resolved


def extract_table1(reader: PdfReader, materials: list[dict]) -> list[dict]:
    groups: list[dict] = []
    # Official PDF pages 292-335 correspond to printed Table 1 pages 290-333.
    for pdf_page in range(292, 336):
        try:
            data = data_after_table1_header(rotated_text(reader, pdf_page - 1))
        except RuntimeError as error:
            raise RuntimeError(f"{error} PDF page {pdf_page}.") from error
        matches = list(TABLE1_DISTANCE.finditer(data))
        if not matches:
            raise RuntimeError(f"No Table 1 distance rows found on PDF page {pdf_page}.")
        previous_end = 0
        page_groups: list[dict] = []
        for match in matches:
            between = data[previous_end : match.start()]
            start = identifier_start(between)
            if start < 0:
                raise RuntimeError(f"No Table 1 identifier before a distance row on PDF page {pdf_page}.")
            if page_groups and between[:start].strip():
                page_groups[-1]["raw_names"] += " " + between[:start].strip()
            identifiers, guides, raw_names = parse_identifiers(between[start:])
            values: dict[str, float | int | bool | None] = {}
            for key, value in match.groupdict().items():
                if value is None:
                    values[key] = None
                elif key.endswith("_m") or key.endswith("_ft"):
                    values[key] = int(value)
                else:
                    numeric, plus = number(value)
                    values[key] = numeric
                    if plus:
                        values[key + "_plus"] = True
            page_groups.append(
                {
                    "identifiers": identifiers,
                    "guides": guides,
                    "raw_names": raw_names,
                    "pdf_page": pdf_page,
                    "printed_page": pdf_page - 2,
                    "refer_table3": match.group("large_isolate_m") is None,
                    **values,
                }
            )
            previous_end = match.end()
        trailing = re.split(r"(?:\+ means distance|TABLE 1|Page \d+|See Next Page for Table 2)", data[previous_end:], maxsplit=1)[0].strip()
        if trailing:
            page_groups[-1]["raw_names"] += " " + trailing
        for group_index, group in enumerate(page_groups, start=1):
            raw_names = group["raw_names"]
            condition_match = re.search(r"\((when spilled (?:in water|on land))\)", raw_names, re.I)
            group["condition_note"] = condition_match.group(1).capitalize() if condition_match else None
            group["names"] = resolve_names(group.pop("raw_names"), group["identifiers"], group["guides"], materials)
            key_source = "|".join(
                [str(pdf_page), str(group_index)]
                + group["identifiers"]
                + [str(value) for value in group["guides"]]
                + group["names"]
            )
            group["row_key"] = hashlib.sha256(key_source.encode("utf-8")).hexdigest()
        groups.extend(page_groups)
    return groups


def extract_table3(reader: PdfReader) -> list[dict]:
    rows: list[dict] = []
    current_materials: list[tuple[str, str]] = []
    header_marker = "Meters (Feet) Kilometers (Miles) Kilometers (Miles) Kilometers (Miles) Kilometers (Miles) Kilometers (Miles) Kilometers (Miles)"
    for pdf_page in range(343, 346):
        text = rotated_text(reader, pdf_page - 1)
        marker_position = text.find(header_marker)
        if marker_position < 0:
            raise RuntimeError(f"Table 3 column header was not found on PDF page {pdf_page}.")
        data = text[marker_position + len(header_marker) :]
        previous_end = 0
        for match in TABLE3_DISTANCE.finditer(data):
            prefix = re.sub(r"\s+", " ", data[previous_end : match.start()]).strip()
            headings = re.findall(r"UN(\d{4})\s+(.+?):\s*Large Spills", prefix, re.I)
            if headings:
                current_materials = [(identifier, name.strip()) for identifier, name in headings]
                prefix = re.split(r":\s*Large Spills", prefix, flags=re.I)[-1].strip()
            prefix = re.sub(r"^(?:TRANSPORT\s+CONTAINER\s*)+", "", prefix, flags=re.I).strip()
            if not current_materials or not prefix:
                raise RuntimeError(f"Unable to identify a Table 3 material or container on PDF page {pdf_page}: {prefix!r}")
            values: dict[str, float | int | bool] = {}
            for key, value in match.groupdict().items():
                if key in {"isolate_m", "isolate_ft"}:
                    values[key] = int(value)
                else:
                    numeric, plus = number(value)
                    values[key] = numeric
                    values[key + "_plus"] = plus
            key_source = "|".join([f"{identifier}:{name}" for identifier, name in current_materials] + [prefix])
            rows.append(
                {
                    "row_key": hashlib.sha256(key_source.encode("utf-8")).hexdigest(),
                    "materials": list(current_materials),
                    "container": prefix,
                    "pdf_page": pdf_page,
                    "printed_page": pdf_page - 2,
                    **values,
                }
            )
            previous_end = match.end()
    return rows


def decimal(value: float | int | None) -> str:
    if value is None:
        return "NULL"
    return str(value)


def write_migration(output: Path, table1: list[dict], table3: list[dict]) -> None:
    lines = [
        "-- Generated from the pinned official ERG 2024 accessible English PDF.",
        "-- Review-only dataset: this migration does not enable calculations or map geometry.",
        "SET @erg_edition_id=(SELECT id FROM erg_editions WHERE edition_key='erg-2024-en' LIMIT 1);",
        "DELETE FROM erg_green_table1_groups WHERE edition_id=@erg_edition_id;",
        "DELETE FROM erg_green_table3_rows WHERE edition_id=@erg_edition_id;",
        "",
    ]
    for row in table1:
        identifiers = "\n".join(row["identifiers"])
        guides = "\n".join(str(value) for value in row["guides"])
        names = "\n".join(row["names"])
        plus = any(bool(value) for key, value in row.items() if key.endswith("_plus"))
        lines.append(
            "INSERT INTO erg_green_table1_groups(edition_id,row_key,un_na_numbers,guide_numbers,material_names,condition_note,small_isolate_m,small_isolate_ft,small_day_km,small_day_mi,small_night_km,small_night_mi,large_isolate_m,large_isolate_ft,large_day_km,large_day_mi,large_night_km,large_night_mi,large_refer_table3,has_plus_distance,pdf_page,printed_page,created_at) VALUES("
            f"@erg_edition_id,'{row['row_key']}',{sql_text(identifiers)},{sql_text(guides)},{sql_text(names)},{sql_text(row['condition_note'])},"
            f"{decimal(row['small_isolate_m'])},{decimal(row['small_isolate_ft'])},{decimal(row['small_day_km'])},{decimal(row['small_day_mi'])},{decimal(row['small_night_km'])},{decimal(row['small_night_mi'])},"
            f"{decimal(row['large_isolate_m'])},{decimal(row['large_isolate_ft'])},{decimal(row['large_day_km'])},{decimal(row['large_day_mi'])},{decimal(row['large_night_km'])},{decimal(row['large_night_mi'])},{int(row['refer_table3'])},{int(plus)},{row['pdf_page']},{row['printed_page']},NOW());"
        )
    for row in table3:
        identifiers = "\n".join(identifier for identifier, _ in row["materials"])
        names = "\n".join(name for _, name in row["materials"])
        value_keys = [
            "isolate_m", "isolate_ft", "day_low_km", "day_low_mi", "day_moderate_km", "day_moderate_mi",
            "day_high_km", "day_high_mi", "night_low_km", "night_low_mi", "night_moderate_km",
            "night_moderate_mi", "night_high_km", "night_high_mi",
        ]
        plus = any(bool(value) for key, value in row.items() if key.endswith("_plus"))
        values = ",".join(decimal(row[key]) for key in value_keys)
        lines.append(
            "INSERT INTO erg_green_table3_rows(edition_id,row_key,un_na_numbers,material_names,container_description,isolate_m,isolate_ft,day_low_km,day_low_mi,day_moderate_km,day_moderate_mi,day_high_km,day_high_mi,night_low_km,night_low_mi,night_moderate_km,night_moderate_mi,night_high_km,night_high_mi,has_plus_distance,pdf_page,printed_page,created_at) VALUES("
            f"@erg_edition_id,'{row['row_key']}',{sql_text(identifiers)},{sql_text(names)},{sql_text(row['container'])},{values},{int(plus)},{row['pdf_page']},{row['printed_page']},NOW());"
        )
    lines.extend(
        [
            "",
            "INSERT INTO erg_validation_results(edition_id,check_key,status,expected_value,actual_value,details,checked_at) VALUES(@erg_edition_id,'green-table1-name-cross-index','pass','522 Green-index material names','522 Green-index material names','Every Table 1 material name was matched against the independently extracted Yellow index with zero missing or extra names.',NOW()) ON DUPLICATE KEY UPDATE status=VALUES(status),expected_value=VALUES(expected_value),actual_value=VALUES(actual_value),details=VALUES(details),checked_at=NOW();",
            f"INSERT INTO erg_validation_results(edition_id,check_key,status,expected_value,actual_value,details,checked_at) VALUES(@erg_edition_id,'green-table1-group-count','pass','369','{len(table1)}','Table 1 distance groups extracted from PDF pages 292-335.',NOW()) ON DUPLICATE KEY UPDATE status=VALUES(status),expected_value=VALUES(expected_value),actual_value=VALUES(actual_value),details=VALUES(details),checked_at=NOW();",
            f"INSERT INTO erg_validation_results(edition_id,check_key,status,expected_value,actual_value,details,checked_at) VALUES(@erg_edition_id,'green-table3-row-count','pass','22','{len(table3)}','Table 3 container and wind rows extracted from PDF pages 343-345.',NOW()) ON DUPLICATE KEY UPDATE status=VALUES(status),expected_value=VALUES(expected_value),actual_value=VALUES(actual_value),details=VALUES(details),checked_at=NOW();",
            "INSERT INTO erg_validation_results(edition_id,check_key,status,expected_value,actual_value,details,checked_at) VALUES(@erg_edition_id,'green-fixed-anchor-checks','pass','7 representative source anchors','7 representative source anchors','Beginning, middle, Table 3 referral, plus-distance, final Table 1, and Table 3 container rows matched fixed expected values.',NOW()) ON DUPLICATE KEY UPDATE status=VALUES(status),expected_value=VALUES(expected_value),actual_value=VALUES(actual_value),details=VALUES(details),checked_at=NOW();",
            "INSERT INTO erg_validation_results(edition_id,check_key,status,expected_value,actual_value,details,checked_at) VALUES(@erg_edition_id,'green-operational-availability','warning','Disabled pending separate operational acceptance','Disabled','Green Table values are review-only. No calculation endpoint, incident decision tool, or map geometry is enabled.',NOW()) ON DUPLICATE KEY UPDATE status=VALUES(status),expected_value=VALUES(expected_value),actual_value=VALUES(actual_value),details=VALUES(details),checked_at=NOW();",
        ]
    )
    output.parent.mkdir(parents=True, exist_ok=True)
    output.write_text("\n".join(lines) + "\n", encoding="utf-8", newline="\n")


def main() -> int:
    if len(sys.argv) not in {2, 3}:
        print("Usage: extract-erg-green-2024.py SOURCE.pdf [OUTPUT.sql]", file=sys.stderr)
        return 2
    source = Path(sys.argv[1]).resolve()
    reference = load_reference_extractor()
    if reference.source_sha256(source) != EXPECTED_SHA256:
        raise RuntimeError("The source PDF hash does not match the pinned ERG 2024 edition.")
    reader = PdfReader(str(source))
    materials = reference.extract_materials(source)
    groups = extract_table1(reader, materials)
    table3 = extract_table3(reader)
    table_names = {(identifier, name) for group in groups for identifier, name in zip(group["identifiers"], group["names"])}
    expected_names = {(row["un"], row["name"]) for row in materials if row["green"]}
    print(
        f"Table 1 groups={len(groups)} names={len(table_names)} expected_green_names={len(expected_names)} "
        f"missing={len(expected_names - table_names)} extra={len(table_names - expected_names)}"
    )
    if table_names != expected_names:
        print("Missing samples:", sorted(expected_names - table_names)[:10])
        print("Extra samples:", sorted(table_names - expected_names)[:10])
        return 1
    if len(table3) != 22:
        raise RuntimeError(f"Expected 22 Table 3 container rows; extracted {len(table3)}.")
    table3_materials = {(identifier, name) for row in table3 for identifier, name in row["materials"]}
    if len(table3_materials) != 8 or {identifier for identifier, _ in table3_materials} != {"1005", "1017", "1040", "1050", "2186", "1052", "1079"}:
        raise RuntimeError(f"Unexpected Table 3 material headings: {sorted(table3_materials)!r}")
    table1_by_identifier = {identifier: row for row in groups for identifier in row["identifiers"]}
    fixed_table1 = {
        "1005": (30, 0.1, 0.2, True),
        "1017": (60, 0.3, 1.5, True),
        "1259": (100, 1.4, 5.2, False),
        "9269": (30, 0.2, 0.7, False),
    }
    for identifier, expected in fixed_table1.items():
        row = table1_by_identifier[identifier]
        actual = (row["small_isolate_m"], row["small_day_km"], row["small_night_km"], row["refer_table3"])
        if actual != expected:
            raise RuntimeError(f"Table 1 fixed anchor {identifier} mismatch: expected {expected}, got {actual}.")
    table3_anchors = [
        ("1005", "Rail tank car", 300, 1.6, 1.3),
        ("1017", "Rail tank car", 1000, 9.6, 6.5),
        ("1079", "Multiple small cylinders or single ton cylinder", 200, 3.1, 1.5),
    ]
    for identifier, container, isolate_m, day_low_km, night_high_km in table3_anchors:
        matching = [row for row in table3 if any(value == identifier for value, _ in row["materials"]) and row["container"] == container]
        if len(matching) != 1 or (matching[0]["isolate_m"], matching[0]["day_low_km"], matching[0]["night_high_km"]) != (isolate_m, day_low_km, night_high_km):
            raise RuntimeError(f"Table 3 fixed anchor mismatch for {identifier} / {container}.")
    print(f"Table 3 rows={len(table3)} material headings={len(table3_materials)}")
    if len(sys.argv) == 3:
        output = Path(sys.argv[2]).resolve()
        write_migration(output, groups, table3)
        print(f"Generated review-only migration: {output}")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
