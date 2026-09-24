# Installation Authorization and Authenticity Design

Status: planned architecture only. The current application remains unrestricted by licensing. This document does not authorize enabling a lock, heartbeat, revocation, or branding change on an existing installation.

## Objectives

- Prevent a copied protected package from completing a production installation without vendor approval.
- Identify official installations and signed official releases without collecting operational records.
- Detect modified protected files and cloned or replayed authorization state.
- Preserve emergency continuity, existing records, exports, and backups during provider or network failure.
- Clearly label demonstration, expired, revoked, and modified installations without destroying customer data.

## First-run gate

For protected distributions, authorization occurs before the installer creates application tables, writes installed configuration, creates the first administrator, activates modules, or accepts operational records. The installer generates a random installation identifier and submits the entered license, normalized hostname, configured base path, product/version, and one-time challenge to the authorization service.

The service returns a signed lease bound to the installation identifier, hostname/base path, product edition, entitlements, issue time, next-check time, grace deadline, and original challenge. The package contains only the verification public key. The signing private key remains outside every distributed package. Failed authorization leaves the application uninstalled and retryable; it must not partially create or erase records.

## Authorization states

| State | Presentation and behavior |
| --- | --- |
| Authorized | Normal agency branding and entitled operation. |
| Check delayed | Cached signed lease remains valid; normal operation with an administrator-only provider warning. |
| Grace period | Existing operation continues with prominent administrator warnings and recovery instructions. |
| Demonstration | Permanent demonstration identity; production use and production integrations disabled. |
| Lease expired after grace | Unlicensed identity and restricted operation; existing data remains readable/exportable. |
| Explicitly revoked | Signed revocation is shown with effective time and recovery contact; existing data remains preserved. |
| Modified or unverified | Protected-file verification failed; official identity, signed updates, and protected activation are unavailable until repaired. |

Network, DNS, TLS, authorization-service, proxy, and local clock failures must remain distinguishable from an explicit signed revocation.

## Authenticity branding

Organization logos are never overwritten or deleted. For Demo, expired-after-grace, revoked, or modified/unverified states, shared renderers substitute a standard warning identity:

> UNLICENSED / UNVERIFIED INSTALLATION  
> Not authorized for operational use or official reporting.

Apply this at the application, public, and print layouts; protected logo responses; supported exports; System Health; module administration; and signed updater. Restoring verified authorization immediately restores the stored organization branding. Temporary provider failure under a valid cached lease does not replace branding.

## Signed releases and integrity

Each protected release and module has a canonical file manifest containing SHA-256 hashes and an Ed25519 signature. Mutable configuration, uploads, logs, caches, organization branding, local data, and documented extension locations remain outside the protected manifest. Installation, activation, update upload, module loading, and scheduled integrity checks verify signatures and hashes. An integrity failure reports exact affected paths, records an audit event, and provides repair instructions without deleting or overwriting local data.

Base64 may encode signatures or signed leases for transport, but it is not encryption or tamper protection. Repeated in-module snippets may call a central verifier as defense in depth, but the root verification boundaries remain installer, bootstrap, module registry, layouts/exports, and updater.

## Heartbeat and privacy

The optional heartbeat exchanges only installation/license identifiers, normalized deployment identity, product/version, nonce/challenge, current signed-lease identifier, and integrity/update status required for authorization. It never sends incidents, users, recordings, narratives, photos, maps, attachments, or agency operational data. Requests are authenticated, replay-resistant, bounded, rate-limited, and auditable without logging full license secrets.

The application caches only signed authorization state and shows last success, next required check, grace deadline, state reason, and recovery instructions. Frequency and grace duration remain configurable policy decisions, with a long emergency-continuity allowance expected.

## Non-destructive enforcement

There is no remote destructive kill switch. After grace, policy may restrict signed updates, integrations, new administrative expansion, and possibly new record creation. Designated emergency administrators retain a documented recovery path, and existing operational records, attachments, exports, backups, audit evidence, and organization-owned data remain available. Licensing must never delete, encrypt, corrupt, conceal, or hold agency data hostage.

## Known boundary

An operator with full control of a PHP host can alter executable source. Cryptographic signatures make official packages and authorization state verifiable and forgery-resistant, but cannot make customer-controlled PHP physically unmodifiable. The system therefore prevents ordinary unauthorized activation, detects modification, withholds official signed services/updates, and distinguishes an approved official installation from a locally altered imitation without claiming an impossible absolute guarantee.
