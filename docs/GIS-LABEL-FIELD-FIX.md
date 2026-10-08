# GIS label choices — 1.34.4-alpha

Chrome inspection on October 7, 2026 confirmed parcel snapshot 7 only offered source_id although a selected parcel contained OWNER, PARID and other attributes.

Previously label choices came from the first 250 records and required a non-null scalar value. Field discovery now reads properties across the saved snapshot in pages of 250, includes null-valued fields, and retains exact source keys. It reads only properties into PHP, not geometry. The existing save validation uses the same field list, so newly discovered fields can be saved through the normal review form. No provider request, reimport, data rewrite or database migration is needed.

Upload the package directly into the site root and refresh the GIS review page. Select PARID for Main name and OWNER for Additional detail, then use Save field choices for this source. Check a parcel containing those fields. Local feature names take priority over imported field choices; clear a local correction only if you want that feature to use the selected imported fields.

The update includes the preceding 1.34.3 file-import visual review files. It does not change import scheduling or metadata verification. Local regression checks cover fields after record 250, null-only fields, parcel owner/ID, exact keys, scalar values, invalid JSON, run isolation, unchanged data, label-save permissions and review access. Hosted MySQL save/reload remains to verify after upload.
