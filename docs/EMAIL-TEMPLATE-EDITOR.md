# Email template editor

Upload this package into the site root. No database migration is required.

As Site Administrator, open Email delivery and choose Edit email templates. Choose an email type. Its default subject and message wording are already filled in. Edit either, preview without sending, then save. No setup is necessary to continue using the defaults. Restore default restores original wording and removes the optional subject prefix, introduction and footer for the selected type.

Placeholders such as {{incident_number}}, {{incident_name}}, {{agency}} and {{recipient}} become live information. Each screen lists the available placeholders for that email type. Keep {{action_link}} as ordinary text in messages that need an incident, audio or account link. The Hub replaces it with a clickable link and includes the URL in the plain-text version. Saving rejects missing required links and unknown placeholders. Other system messages require {{original_message}} to preserve source-specific information.

Invitations, verification and password recovery now have separate editable defaults. Previously saved additions for their combined account-message template carry forward to each type until changed or restored. Templates apply when a new message is queued. Existing queued messages are unchanged. The SMTP connection test remains a fixed diagnostic message and does not use these templates. No email is sent by Preview.

Formatting supports simple paragraphs, emphasis, lists and HTTP/HTTPS links. Images, scripts, embeds, custom styles and event handlers are removed on the server. Only Site Administrators can edit templates. Preview sends no email. Site configuration backups include these settings.

TinyMCE 8.9.3 Community is self-hosted at public/assets/vendor/tinymce. It does not require a Tiny Cloud account. Its GPL-2.0-or-later license and upstream notices are included with the component; the package includes its unminified JavaScript source. Upstream source: https://github.com/tinymce/tinymce/tree/8.9.3 . TinyMCE licensing documentation: https://www.tiny.cloud/docs/tinymce/latest/license-key/ . Keep these notices with distributed copies; review compatibility with the final OPSHUB distribution license before release.

Local checks cover retained original links, plain text and HTML rendering, Unicode, unsafe markup removal and size limits. Hosted editor loading, save/restore and received email formatting still require verification after upload.
