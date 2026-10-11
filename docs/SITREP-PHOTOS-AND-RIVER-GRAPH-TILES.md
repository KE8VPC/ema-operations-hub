# SITREP photos and selected river gauge charts

Extract the package into the existing site root. No migration or fresh installation is required. It includes the earlier automatic river snapshot graph fix and charts-at-end layout.

## Include photos in a SITREP

1. Upload JPEG/PNG images to an incident or its linked damage assessments.
2. Select the primary incident in the SITREP, save the draft, and reopen it.
3. Open Include incident and damage assessment photos. Select up to ten images, edit captions and set order numbers (1 prints first).
4. Save the draft. Photos print in a final attachment section after the river charts. Approved reports must return to draft before changing selections.

The report stores bounded image copies in its reporting details; revisions and database backups retain these copies. Original files are unchanged. PHP GD resizes them to at most 1,400 pixels along the long edge and compresses them to no more than 250 KiB each. Without GD only already-small JPEG/PNG files can be copied; the page reports when resizing is needed. Input images over 10 megapixels need resizing first. Selected sources must belong to the linked incident and be accessible to the author. Restricted sources require restricted SITREP distribution. Existing copies remain saved even after source removal, so removal from a report must be explicit. Captions and order may be revised while old revisions remain unchanged.

Google Docs export remains text-only. Use the printable Hub report for photos and charts.

## Selected river gauge graph tile

Open Site or Agency dashboard settings and add River gauge graph. Choose exactly one authorized gauge, choose 24 hours, 72 hours or 7 days, and save. Existing River gauge monitoring tiles retain their readings/status behavior. Graph tiles refresh from saved readings; they never trigger USGS requests. Each measurement series uses its own scale and source label. Manual observations use dashed connections; a single observation is a point. The latest 1,000 observations in the selected period bound query size.

## Verification

Local tests cover photo permissions, restricted distribution, caption escaping, compression, copy preservation after source removal and an actual SITREP update with revision preservation. Actual Site and Agency graph tile save/refresh checks and selected-gauge isolation tests passed. No provider requests or email were sent. Hosted browser layout, printing and actual photo selection remain acceptance checks after upload.
