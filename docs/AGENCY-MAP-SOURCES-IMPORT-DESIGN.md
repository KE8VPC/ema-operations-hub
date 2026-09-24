# Agency Map Existing Sources and External Imports

## Existing application data

Workspace owners and collaborators may select only records already visible to them:

- organization facilities and stations;
- incidents with usable or approved fallback locations;
- damage assessments with coordinates;
- road closures, hydrants, search areas and tracks, hazards, resources, and other operational features.

The workspace stores a reference, not a duplicate. Every screen, print, and export request must re-evaluate the current viewer's organization membership, incident share, restricted-data permission, source status, and workspace access. If either side of that authorization fails, the referenced item is omitted. Revocation or expiration therefore takes effect without rebuilding the workspace.

## External files

The first supported formats are KML and GeoJSON. Upload processing must:

1. enforce upload, expanded-size, feature-count, coordinate-count, and geometry-depth limits;
2. reject remote references, executable content, XML entities and document types;
3. calculate and retain a SHA-256 source fingerprint;
4. parse into a staged server-side record rather than publishing immediately;
5. show feature name, type, validation status, and errors before import;
6. require explicit selection and confirmation of rows;
7. normalize accepted geometry to canonical GeoJSON containing only type and coordinates;
8. create workspace-owned snapshots with source provenance and audit events;
9. prevent duplicate active imports of the same file into the same workspace;
10. allow a failed or abandoned stage to expire without affecting the active map.

External snapshots inherit the workspace's sharing boundary. Their original source is not treated as authoritative after import; users must deliberately replace or re-import changed external data.

## Interface

Each editable workspace receives two distinct actions:

- **Add existing data** — reference authorized live records.
- **Import external file** — stage KML or GeoJSON for review and snapshot import.

The distinction must remain visible in the map legend, feature index, printable map, audit log, and later exports.
