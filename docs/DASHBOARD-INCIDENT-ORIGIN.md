# Dashboard incident creation source

Recent activity now labels automatically created incidents as Automatically entered by Active911 polling or Automatically entered by pager audio scanning. Manual incidents retain the creator name. Reviewed Active911 and pager incidents show their source and the person who reviewed them. Normal activity entries retain their author.

Labels use the original creation event, not later audio or CAD links, so linking a manual incident does not make it appear automatic. Existing Active911 creation events already distinguish automatic creation from review. Older pager creation events use their saved creation description when no explicit mode was recorded; future pager events record that mode. No database migration is needed. This changes presentation only and does not rewrite audit records.

Upload all contents directly into the site root and refresh Home. Recent activity remains limited to three entries and retains existing incident access rules.
