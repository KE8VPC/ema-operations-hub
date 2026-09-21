# GIS scheduled-job controls — Core 1.3.52

This file-only update adds System Administrator controls for the existing GIS snapshot worker. It does not add or change database tables and does not create a changelog entry.

## Upload

Back up the application files, extract the FTP ZIP, and upload its contents over the application root with paths preserved. No Core or module migration is required. Confirm the System page reports Core 1.3.52.

## Configure automatic GIS updates

1. Open **Administration → GIS imports and sync**. Enable the intended GIS source, record the reuse-permission reference, and select Quarterly or Semiannual scheduling.
2. Open **System → Scheduled jobs**. In the GIS snapshot importer row, turn on **Enable job**.
3. For pseudo-cron, also turn on **Allow visitor triggering**, save the job, then enable the global visitor-triggered scheduler near the top of the page. The global setting still requires the current administrator password.
4. For a hosting-provider cron job, leave visitor triggering off and invoke `tools/import-gis-snapshots.php` through PHP CLI. The GIS job itself must remain enabled.
5. Use **Run now** to perform one throttled importer step. Confirm a recent execution appears with a result. Each execution is deliberately bounded and a full snapshot can require multiple runs.

Imported snapshots still require administrative review and explicit approval before they replace the active map overlay. Disabling the scheduled job does not delete sources, runs, snapshots, or the currently approved overlay.

## Acceptance

- Saving the GIS switches asks for confirmation and returns the row as Enabled.
- Run now is unavailable while disabled and works after enabling.
- With visitor triggering allowed and the global pseudo-cron setting enabled, later page traffic advances a due GIS import subject to the existing throttle.
- Turning off Enable job also turns off visitor triggering and clears its next scheduled run.
- Pager Audio, weather, and OHGO job configuration remains on their dedicated settings pages.

## Hosted result

Accepted on the hosted test installation on 2026-09-20. The administrator confirmed the cumulative Core 1.3.52 package, including the GIS scheduled-job controls and the Operational Mapping 1.19.3-alpha shared-view repair, restored normal map rendering and was accepted for continued development.
