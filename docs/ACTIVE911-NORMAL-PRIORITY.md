# Active911 default incident priority

Missing, null or blank provider priority now defaults to the active incident priority named Normal for automatic creation and the reviewed-creation form. The provider/CAD priority remains as received; Normal is a local incident default, not a claimed provider value.

A supplied priority with an active explicit priority mapping takes precedence. An unmapped supplied priority also uses Normal pending review. Reviewers can change the incident priority before creating it. If Normal is absent or inactive and no mapping applies, creation requires correcting the priority configuration rather than silently choosing Low.

Existing incidents are not reclassified. No migration is needed for this priority change. This package also includes the latest API inspector and earlier sharing repair; apply any earlier pending module migration shown in Modules and plugins.

Upload all contents directly into the site root. Refresh the call review page. New automatic incidents should receive Normal when the source priority is empty.
