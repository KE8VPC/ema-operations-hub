# Incident-detail operational map

Operational Mapping 1.7.0-alpha adds a compact, permission-aware map to an incident page. It displays the incident's entered coordinates or the already supported approved-primary-facility fallback, incident-linked operational point/line/polygon features, and damage assessments that the reader is authorized to view.

The panel is loaded from the Operational Mapping module only when that module is enabled and the account has `mapping.view`. The module endpoint independently verifies incident access, restricted-record access, feature visibility, organization scope, and Damage Assessment permission. The incident page never embeds unrestricted database coordinates in advance of that check.

The footer identifies approximate fallback locations. A link opens the full Operational Map. If the module is disabled, permission is absent, or the endpoint rejects access, the incident page continues without the panel.

## Hosted acceptance

1. Open an authorized incident with exact coordinates and confirm its marker and location statement.
2. Open an authorized incident without coordinates and confirm the approved primary-facility fallback is visibly labeled approximate.
3. Link point, line, and polygon features to the incident and confirm only authorized geometry appears.
4. Confirm authorized damage assessments for that incident appear and open correctly.
5. Test an account without `mapping.view`, an account without incident access, and a restricted incident direct endpoint URL.
6. Disable Operational Mapping and confirm incident pages continue normally without a broken placeholder.
