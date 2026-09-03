# Situational Awareness Dashboard 0.3.0-alpha FTP update

This incremental update builds on Core 1.3.13 and Situational Awareness 0.2.1-alpha. It includes the deferred administration-page overflow correction and adds approved-domain policy, persisted source checks, stale and failure indicators, official-source fallbacks, restrictive display headers, and source-test audit events.

Hosted acceptance completed on 2026-09-03 using PHP 8.5.5. The accepted installation reported version `0.3.0-alpha`, enabled and compatible state, zero pending migrations, zero failures, and healthy status. The NWS image source returned HTTP 200 with `image/gif`, produced audited `situational_source.tested` events, displayed its stale/fallback state, rendered in the wallboard, enlarged successfully, and returned to the grid with Escape. The administration page no longer showed page-level horizontal overflow. The final archive includes the PHP 8.5 `curl_close()` compatibility correction.

## Installation

1. Back up the application files and database.
2. Deactivate Situational Awareness Dashboard under **Administration → Modules**.
3. Extract the update ZIP and upload its contents over the application root with paths preserved.
4. Apply module migration `002_source_reliability.sql`.
5. Reactivate the module and confirm version `0.3.0-alpha`, zero pending migrations, zero failures, and healthy status.
6. Open **Administration → Situation Dashboard Settings**. Configure exact approved source domains or reviewed wildcard domains. Leaving the list blank retains compatibility with all public HTTPS hostnames.
7. Run **Test source** for each configured source. Review the recorded status, HTTP response, content type, checked time, and message.

## Acceptance checks

- Confirm the settings page has no horizontal page-level scrollbar at desktop and mobile widths.
- Confirm the existing NWS radar source remains configured and playable after migration.
- Confirm an approved source can be saved and tested and produces a `situational_source.tested` audit event.
- Confirm a hostname outside a non-empty approved-domain list is rejected and omitted from portal and wallboard rendering.
- Confirm direct IP, embedded-credential, non-HTTPS, nonstandard-port, local, private, and reserved destinations are rejected.
- Confirm failed browser media displays a visible unavailable state and an attributed external fallback link.
- Confirm a successful source becomes stale after the configured threshold when it has not been retested.
- Confirm tile enlargement, Return to wallboard, Escape, rotation pause, and normal rotation still work.

Do not remove or redirect the existing `/dashboard/v3/` deployment during this alpha acceptance cycle.
