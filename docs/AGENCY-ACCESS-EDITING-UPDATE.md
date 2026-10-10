# Editable agency access mode

Extract into the site root. No migration required. This package includes the full preceding agency-preview update and enables edits.

System → View as agency user → select agency and account → Start agency access mode. Read-only restrictions on normal actions are removed. Actions retain the selected account's permissions and agency scope. The authenticated session remains the Site Administrator's; audit entries identify the administrator and include the selected account/agency context. Record owner/editor fields may reflect the selected acting user, while the audit identifies the real administrator.

The return button, 30-minute expiration, target account checks and form-token rotation remain. A write from an expired or invalidated mode is rejected rather than falling back to administrator privileges. Account-security routes and Google authorization callbacks remain unavailable in agency access mode; return to Site Administrator for those actions. Pseudo-cron remains skipped on requests in this mode.
