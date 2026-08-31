# Organization model

An **organization** is the accountable entity that owns configuration, memberships, records, or an external-response identity. Organizations include departments, districts, teams, government partners, nonprofits, utilities, towing companies, railroads, hospitals, and other mutual-aid resources.

**Capabilities** describe services an organization can provide. A combined department can have Fire Suppression and Emergency Medical Services without being duplicated. Capabilities never grant application or incident access.

**Facilities** are physical locations belonging to an organization, including headquarters, stations, posts, offices, dispatch centers, shelters, warehouses, and partner sites. Coordinates and map visibility prepare the later mapping module but do not grant incident access.

**Memberships** connect users to organizations. Each membership may hold that agency's optional unit, member, badge, or call-sign identifier for the user. The identifier belongs to the membership—not the global user—so the same person can have a CERT member number and a different fire, EMS, or partner-agency identifier. It does not grant access or permissions. An organization may participate in incidents without allowing user accounts; this is appropriate for outside resources whose activity must appear in reports but whose personnel do not sign in.

**Incident ownership** identifies the organization responsible for the local incident record. **Incident participation** separately records a participating, mutual-aid, supporting, notified, requested, or cancelled organization and its assigned, dispatched, en-route, on-scene, released, or cancelled status.

Participation and access remain separate. A notified-only entry never grants access. Other participation may grant access only through an explicit authorized share or a configured active relationship. Restricted incidents continue to require the existing server-side restricted-access rules.
