# Historical manual river readings CSV import

Extract opshub-river-manual-csv-update-20261009.zip directly into the site root.
No new database migration is needed. Existing River Gauges storage is used.
The package also makes Add alert level closed by default inside Alert levels and
monitoring.

## Import

1. Open Weather, River gauges, and select the local/manual gauge.
2. Choose Import historical manual CSV.
3. Select your CSV, its separator and text encoding. Check First row contains
   column headings only if that row is headings rather than data. Upload.
4. Review the first five raw records and choose each column's meaning. No column
   meanings are preselected. Required fields are observation date/time, reading
   value, unit and observer/source. Unit and observer may instead be fixed values
   that you explicitly enter for the whole file. Additional inches and notes are
   optional columns.
5. Choose whether date and time are together or separate. Choose the exact format
   using the displayed examples. For dates without a time column, explicitly
   enter a fixed time. All times use the site timezone. Values use a decimal point.
6. Preview mapped readings. Invalid records block the import; the first 20 errors
   are shown. Change mappings or fix the CSV. Correct date ordering matters:
   month/day and day/month are different and are never guessed.
7. Confirm Import reviewed historical readings. The server rechecks mappings,
   session ownership, agency permissions and records before saving. Preview expires
   after 20 minutes. A preview is bound to the uploading user and gauge.

For 4 feet 7 inches, select the feet/value and additional-inches columns and use ft.
For decimal feet, meters or total inches, leave Additional inches unmapped.
Supported units are ft, m and in. A mapped unit column can also contain common
words such as feet, meters and inches.

Each file supports up to 2 MiB, 5,000 data records and 30 columns. Split larger
files. UTF-8 and explicitly selected Windows-1252 text are supported. CSV fields
containing commas or line breaks must be quoted properly.

Historical readings remain Manual observations with Historical CSV import as
quality and the importing user recorded. Same observation time, unit and numeric
value is a duplicate and is skipped; observer/notes on existing records are not
replaced. A conflicting value at the same time and unit blocks and rolls back the
whole import. Existing data is never overwritten. Conflicts within the CSV are
reported during preview.

Historical imports never generate alert emails or incidents, even if a record
is recent and beyond an alert level. They can change the latest saved reading and
visible status. Normal subsequent manual entries still evaluate current alerts.
USGS gauges cannot receive manual CSV observations: use a separate local gauge.
Use the gauge's graph period and start date to view imported history.

## Local validation

29 checks passed for explicit reordered mappings, combined/separate date and time,
fixed values, feet/inches, wrong formats, invalid/future dates, quoted fields,
UTF-8 BOM, chosen Windows encoding, repeats, conflicts and transaction rollback,
quiet historical imports, escaped previews, preview tokens/expiry, agency scope
and USGS separation. The actual preview and commit controllers were exercised.
Existing gauge and alert checks passed, including Add alert level being closed.
PHP syntax and ZIP contents were verified. Hosted CSV upload and visual acceptance
remain to be checked after upload.
