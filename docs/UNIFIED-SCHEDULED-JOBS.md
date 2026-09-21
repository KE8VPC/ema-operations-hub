# Unified scheduled-job dispatcher

One hosting cron entry can service every enabled EMA Operations Hub background job. Run the application with the same PHP CLI major/minor version used by the website and point it to:

```text
php /absolute/path/to/application/tools/run-scheduled-jobs.php
```

Schedule that command once per minute. The dispatcher does not run every task every minute: it selects at most ten jobs whose individual records are enabled and due, then each job calculates its own next run from its configured interval. Existing per-job leases and Pager Audio, weather and OHGO locks prevent overlapping work. A separate dispatcher lock prevents two copies of this command from processing the queue concurrently.

The real-cron dispatcher does not require **Allow visitor triggering**. That switch applies only to pseudo-cron. Leave global pseudo-cron disabled when reliable real cron is active unless a deliberately tested fallback policy is needed.

## Included job types

- Weather and Alerts polling
- OHGO traffic synchronization
- Progressive GIS snapshot steps
- Outbound email queue delivery
- Enabled Pager Audio scan, missing-file reconciliation and retention cleanup

Only jobs enabled in their normal administration pages run. New registered jobs can use the same dispatcher after their implementation adds a Scheduler execution handler.

## Important boundary

This command updates operational data and performs configured maintenance. It does **not** download or install application releases, overwrite PHP files, apply Core or module database migrations, activate modules, change provider credentials, or enable disabled jobs. Software upgrades remain an explicit administrator-reviewed process.

## Acceptance

1. Confirm the PHP CLI command opens the installed application and returns either `No enabled scheduled jobs are due.` or one line per due job.
2. Enable one low-risk accepted job and set it due, run the dispatcher manually, then confirm its Scheduled Jobs history records `cron` as the trigger.
3. Run it again before the interval and confirm the job does not rerun.
4. Confirm a disabled job remains untouched and a job with visitor triggering off still runs through real cron when enabled and due.
5. Confirm pseudo-cron remains disabled if real cron is the selected scheduler.
6. Add the once-per-minute hosting cron only after the manual command passes with the host's correct PHP executable and absolute application path.
