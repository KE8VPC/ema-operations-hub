# Incident Configuration editor maintenance update

This file-only 1.3.1 maintenance update makes predefined incident types, statuses, and priorities editable. It does not contain SQL and requires no migration.

Administrators can change names, six-digit colors, and whether a value is available on incident forms. Statuses also expose their Closed-state flag while retaining a stable internal key. Priorities expose their numeric level. The dashboard treats the highest active level as critical instead of assuming level 4.

Deletion is allowed only when no incident references the value. At least one value and one active value must remain in every category. Values that are already used should be made unavailable rather than deleted; historical incidents continue to display them.

For FTP installation, upload the extracted files to matching paths beneath the directory containing `index.php`, overwrite the four existing files, hard-refresh the Incident Configuration and dashboard pages, and confirm existing incident forms still list active choices. Back up the four remote files first.
