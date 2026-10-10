# Correct the owning agency of an incident

Site Administrators open the incident and choose **Correct owning agency**. The Edit incident screen also links to this correction. Ordinary incident editing keeps the owner fixed so that ownership cannot change without reviewing linked records and access.

1. Select an active agency that is allowed to own incidents.
2. Choose whether the previous owner should retain **View access**. This is off by default. The previous owner's ordinary ownership access ends after the move; independent access through another agency membership or site role may remain.
3. Preview the new owner and access changes. Existing automatic shares are revoked and the new owner's active automatic-sharing rules are applied. Restricted incidents use only rules allowing restricted data. Deliberate manual/participant shares and revocations for other agencies remain, even when an automatic rule would otherwise grant broader access.
4. Take a site backup and stop editing the incident during correction. Enter the reason and type MOVE. The reviewed preview lasts ten minutes. Changes to the incident, agency settings, share rows, relevant relationship rules or linked counts require another preview.

The incident keeps its ID, number, name, times, status, restrictions and source links. The new owner's authorized members gain access according to their membership permissions. A redundant share to the new owner is revoked because its ownership permissions now apply. Choosing previous-owner access grants View rather than retaining a previous collaboration/manager share.

Agency-specific reports and records do not automatically change agencies. NERIS reporting drafts, approved reports, unit work, damage assessments, maps, uploads and historical assignments keep their own existing ownership. Participation records remain; participation alone does not give access. The preview lists retained records for review. If records themselves were entered under the wrong agency, correct them through their own workflows or the upcoming module recovery controls. Do not relabel a unit's actual work as work performed by another agency.

CAD and pager source identity and original detected agency remain. Reassignment does not edit Active911 call rules, credentials, pager configuration or another agency's reporting identity. Correct the relevant call rule separately when future calls should be assigned differently. Existing reporting packages, exports, queued or sent notifications and historical audit records retain their original content. This correction queues no email and publishes no new incident-created event.

Updates run in one database transaction. A sharing failure rolls back ownership changes. The audit records the old and new agencies, reason, access choices and retained record counts. Closed, restricted, voided and inactive-owner incidents remain available to Site Administrators through this recovery path; voided incidents remain voided after reassignment.

No database migration is required. Local acceptance uses a disposable MySQL database and fictional agency records; it sends no email and makes no provider requests. Hosted acceptance remains pending.
