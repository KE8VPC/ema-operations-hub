# OPSHUB

A modular-monolith PHP 8.1+ and MySQL 8/MariaDB emergency-management operations platform designed for standard shared or managed hosting. Organization identity is configurable, and the application supports the domain root, a subfolder such as `/ema/`, or a subdomain without code changes.

The project is intended to serve jurisdictions and participating organizations as a broad EOC-style dashboard for operations, monitoring, planning, coordination, documentation, situational awareness, exercises, planned events, response, and recovery. Its core is jurisdiction-neutral and does not represent an official government system or endorsement. Regional integrations such as OHGO, county GIS catalogs, and jurisdiction-specific reference libraries are optional and do not define the platform's geographic scope. See [Project Intent](docs/PROJECT-INTENT.md).

Ops Hub aims to offer a lower-cost, flexible alternative to commercial platforms such as ESO, Emergency Networking / Tyler, WebEOC and Station Boss for the workflows an installation needs. Optional modules, documented integration interfaces and portable data exchange should let agencies expand gradually and connect other applications. Affordability is a design goal; feature parity and total-cost savings have not been established.

## HazMat tools and shared search

The optional HazMat module combines permission-aware local NIOSH / ERG lookup with clearly labeled official CAMEO Chemicals and MARPLOT resources. Core Search finds accessible incidents, approved agency documents and policies, EOC activations and enabled chemical reference indexes. See [setup, source attribution and verification limits](docs/HAZMAT-AND-HUB-SEARCH.md).

## Product scope and comparison

See [Ops Hub compared with Station Boss, ESO and Emergency Networking / Tyler](docs/PRODUCT-COMPARISON.md) for a dated capability comparison, current gaps and the proposed coordination role alongside fire/EMS records systems.

## Included in this milestone

- First-run web installer and server readiness checks
- Configurable public URL, base path, timezone, and database connection
- Retry-safe MySQL schema setup and initial administrator creation
- Password hashing/verification, login throttling, secure sessions, and CSRF protection
- Users, roles, permissions, organizations, and audit logging
- Responsive Bootstrap dashboard and administration shell
- Central exception handling and protected daily logs
- Private upload storage with random names, extension allowlist, size limits, hashes, and metadata
- Subfolder-safe Apache rewrite and access-control rules
- Authenticated system health page
- One-time database migrations and application version checks
- Last-administrator lockout prevention and session revocation
- Organization management and role permission matrix
- CLI-only emergency administrator recovery
- Organization-scoped incident management and activity timelines
- Participating organizations, assignments, and protected incident attachments
- EOC activations, linked incidents, and operational periods
- Live operational dashboard and incident classification administration
- Pager MP3 filename mappings, incident-generation policies, correlation windows, and recurring test schedules
- Editable footer and revision display
- Unit narratives with amendment history, activity corrections, and assignment completion
- Operational/training/test classifications and printable incident reports
- Audited, recoverable incident and EOC void/restore controls
- Durable integration event outbox for future Google Chat, RSS, Active911, and pager delivery workers
- Authenticator-app TOTP with encrypted secrets, one-time recovery codes, replay protection, and role-based enforcement
- Administrator 2FA policy/reset controls and SSH-only emergency authenticator recovery
- Validated SFTP-installed module manifests with compatibility and dependency checks
- Module-owned routes, navigation, permissions, migrations, views, health, and isolated logs
- Administrator activation/deactivation controls and SSH-only emergency module disable
- Protected default-theme boundary for later presentation separation
- Public What’s New page with administrator-managed release status and publication controls
- Server-side Audit Log pagination with bounded page sizes
- Disabled-by-default Pager Audio integration plugin for externally recorded two-tone MP3 files
- Upload-completion checks, filename parsing, duplicate hashes, pager-test exclusions, and extended incident matching
- Authenticated range playback, administrator review decisions, scanner health, and scheduled-task support
- Multiple organization memberships per user with centralized incident and EOC access checks
- Explicit incident sharing, participating-organization access, share revocation, and related incidents
- Pager identity discovery with administrator approval, organization mapping, ignoring, and reprocessing
- Printable EOC activation reports and incident-linked pager audio controls
- Optional visitor-triggered pseudo-cron with shared leases and manual scheduled-job controls
- Multi-capability organizations with local, countywide, regional, statewide, and federal response scope
- Multiple stations, posts, offices, warehouses, and partner facilities with map-ready coordinates and visibility controls
- Optional NERIS entity and station crosswalks as a Level 1 data-model foundation; no API submission or compliance claim
- Separate NERIS reportability, reporting-owner, local validation, and immutable non-submittable snapshot workflow
- Semantic changelog ordering by version within pinned and unpinned release groups
- Optional Safety References module with a curated NIOSH NMAM catalog framework, authoritative-source verification history, incident links, and CSV metadata export
- Protected incident MP4 playback with validated range requests, configurable media limits, captions, and printable incident photos
- Damage Assessment 2.2.0-beta with online/offline field capture, live-GPS and JPEG EXIF provenance, recoverable assessment and individual-photo lifecycle controls, duplicate evidence detection, bounded organization-scoped devices, protected reports, incident-area filtering, and CSV export
- Delegated organization user administration with explicit per-membership authority and protected Operator/Viewer-only scope
- Organization contact directory, tenant/incident eligibility, station numbers, and structured mutual-aid participation status and timestamps
- Dedicated state-issued five-digit FDID for fire-service organizations, kept separate from the national NERIS Entity ID
- Per-agency user unit/member identifiers with organization-specific narrative defaults
- Persistent System Administrator notifications for pending Core and module database updates
- Optional Operational Mapping 1.3.0-beta module with authenticated facility, incident, and Damage Assessment markers, facility-type filtering, staged KML point/line/polygon/MultiGeometry import, organization and incident feature layers, permission-filtered KML export, OpenFreeMap vector maps, and a provider-neutral continuity fallback
- Confirmed Core update and module lifecycle controls without repeated password entry, while retaining authenticated authorization, CSRF protection, compatibility checks, required deactivation reasons, and audit logging
- Hosted MySQL-compatible Operational Mapping import migration using a non-reserved source-row sequence column
- Configurable TwoToneDetect/compatible-recorder source profiles with per-record source identity, source timezone, receipt timing, and optional stale-source health warnings
- Organization-scoped NIMS-aligned Situation Reports with operational-period links, review/approval workflow, immutable revision snapshots, and branded printing
- Situational Awareness 0.4.1-alpha with database-relative source freshness checks that avoid PHP/database timezone drift
- Readable incident labels throughout operational screens and corrected page-safe incident-photo printing

For a new deployment, start with [INSTALL.md](INSTALL.md). Existing installations should follow [docs/UPGRADING.md](docs/UPGRADING.md). Detailed hosting guidance is in [docs/HOSTING.md](docs/HOSTING.md); the governing scope is in [docs/PROJECT-INTENT.md](docs/PROJECT-INTENT.md), architecture and security notes are in [docs/ARCHITECTURE.md](docs/ARCHITECTURE.md), and the staged external-reporting boundary is in [docs/NERIS-COMPATIBILITY.md](docs/NERIS-COMPATIBILITY.md). Optional provider-specific notes may be kept as separate supplemental guides.
