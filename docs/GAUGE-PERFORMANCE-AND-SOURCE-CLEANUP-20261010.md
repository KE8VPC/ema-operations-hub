# Gauge performance and source cleanup

Extract the update into the existing site root. No migration is required. Includes the previous snapshot deletion and request lookup optimization update.

Gauge lists, home river alerts, and dashboard river tiles now fetch latest readings and alert settings in two bounded queries instead of two per gauge. Selection is still filtered by existing agency access before batching. No persistent reading or permission cache is introduced.

Local verification: 66 batch equivalence, scope and integration checks passed; 20 gauges used 2 SELECT queries instead of 40. Eight graph permission checks and 13 frozen snapshot/chart preservation checks passed. This measures query count, not hosted latency.

Removed 35 unminified TinyMCE scripts whose minified counterparts remain. The email editor loads tinymce.min.js, which selects minified dependencies. License notices are retained. Removed 21 unreferenced instructions for historical packages; current installation, upgrade, architecture, research and legal documents remain. No runtime PHP was removed merely because it appeared old.

Source size removed: 5646709 bytes. Existing installations can optionally follow OPTIONAL-HOSTED-CLEANUP-20261010.txt; ZIP overwrites do not delete old hosted files. Local outputs, archive and tmp folders account for much of checkout size and must remain excluded from install packages. They are not runtime source and were not deleted in this pass.

After uploading, check the gauge list, one gauge detail, home river alert status, a selected-gauge dashboard tile and email template editor. Saved readings and report snapshots remain intact. Full repository dead-code and markup review is still pending; this is a focused safe first cleanup.
