# Core module boundary review

Scheduler checks passed against guarded disposable local MySQL: cron and pseudo-cron exclude disabled-module jobs; direct runs are skipped without new failure history; old failures are excluded from attention counts; disabled health explains pausing; reactivation preserves job preferences. Twelve module view boundary checks passed. Help visibility checks passed after adding river gauge and ePCR module ownership. Incident async Pager Audio and ERG panels now also require module availability. Broken ellipsis text on the incident page replaced with plain three-dot punctuation.

The optional-reporting test now compares the complete declared and registered route sets instead of a stale fixed route count. All 95 checks passed with the local SQLite fixture, including disabled routes, permissions, preserved records and reactivation. No hosted site-wide modules were disabled in this pass.

Upload into site root; no migration. Check incident text and disabled river/ePCR Help visibility on the hosted test site.

Hosted Chrome verification: incident 41 shows View access and clean Loading linked Pager Audio... text. Temporarily turning off river gauges and ePCR for Acceptance Test B removed their dedicated Help guides. The combined SITREP/photos/river-tile guide remained available through other enabled modules. Both module preferences were restored and the administrator returned to Site Administration. No migration or additional runtime upload is needed for this test correction.
