# Current Help workflow consistency

The operational Help guides now describe the current single-agency workflow rather than the retired agency selector and separate monitoring/job switches. Utility outage setup, Wind automatic checks and historical direction arrows, River monitoring/alert configuration, dashboard tile setup, account roles and participating-agency access wording are updated. Participating agencies explicitly do not grant local accounts or access.

Account security explains passwordless passkey/security-key sign-in, device verification, hostname binding, fallback verification and recovery. The new Application release updates guide explains the configured trust requirement, signed uploaded packages, explicit approval, verified backups and the recovery-required stop. It does not enable checks, install updates or change authorization. Road-closure instructions now identify the existing Manage public road closures permission for public notice changes.

The printable Help report uses the configured installation title with HTML escaping instead of a hardcoded default brand. Search, module visibility, reader/administrator permissions and printable-guide controls retain their existing handlers.

Local checks: 24 actual-controller/template smoke checks, 35 isolated Chrome checks at desktop/tablet/phone widths, and Letter/A4 print generation passed with fictional accounts and modules. These checks did not sign into a hosted installation, change operational records, register credentials or contact providers. Hosted Help verification and physical printing remain unverified.

This pass adds no schema migration. The combined manual update retains pending Core migrations 115/116 from the earlier updater/ePCR removal work and the Wind ZIP/device-location controls. Preserve local configuration, storage and server rules. The River Gauges request to remove the visible Owning agency: label is recorded in ROADMAP-SUMMARY.md only; it has not been implemented in this pass.
