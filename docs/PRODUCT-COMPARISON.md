# Ops Hub compared with fire and EMS management platforms

Reference date: October 6, 2026. This is a planning reference, not a purchasing recommendation, certification claim, or hands-on evaluation of competing products. Vendor descriptions come from their public product pages; specific editions, contracts, integrations and availability require confirmation. Ops Hub status reflects the repository and project testing at this date, not a guarantee of production readiness.

## Positioning

Ops Hub is developing into a jurisdiction-owned emergency-management and coordination platform. Station Boss, ESO and Emergency Networking focus more heavily on fire/EMS department operations and required records. There is meaningful overlap, but the primary needs differ.

Tyler Technologies acquired Emergency Networking in July 2025. Its offerings are now part of Tyler's Fire & EMS portfolio. [Acquisition announcement](https://investors.tylertech.com/news/news-details/2025/Tyler-Technologies-Acquires-Emergency-Networking/default.aspx)

## Cost and flexibility goal

Ops Hub aims to be a lower-cost alternative to commercial offerings such as ESO, Emergency Networking / Tyler, WebEOC and Station Boss for selected emergency-management and public-safety workflows. It should also support incremental expansion and integration with other applications through optional modules, documented APIs and portable data exchange. This goal does not establish feature parity or measured savings; a cost comparison must include hosting, implementation, maintenance, training, integrations and support. WebEOC is named here as a project reference point; this document's feature table has not yet evaluated it.

## Capability comparison

| Area | Ops Hub at this checkpoint | Station Boss | ESO | Emergency Networking / Tyler |
| --- | --- | --- | --- | --- |
| Primary purpose | Shared incident awareness, EOC coordination, mapping, documentation and recovery | Broad fire-department management | Fire/EMS records, reporting, readiness and analytics | Fire/EMS reporting and connected public-safety workflows |
| Incidents and dispatch intake | Active911 ingestion, agency call rules, routing, review, pager-audio intake and incident creation; provider behavior continues to be tested | Advertises dispatch notifications, console, routing and incident reporting | Fire incident records and reporting within its broader platform | Fire incident reporting and connections to Tyler response products |
| EOC and multi-agency coordination | A central focus: activations, operational periods, SITREPs, agency ownership and controlled sharing | Published focus is department operations | Published focus is fire/EMS operations | Broader public-safety ecosystem; exact EOC capability depends on products |
| Fire reporting / NERIS | Data-model and local preparation foundations; no accepted submission integration | Advertises NERIS reporting and validation | Offers NERIS migration and reporting products | Advertises NERIS reporting capability |
| Patient-care reporting | No clinical ePCR system | Advertises ePCR | Established EHR/ePCR offering | ePCR is a core offering |
| Scheduling, training and personnel | Accounts, memberships, incident staffing and assignments; no full workforce suite | Advertises scheduling, certifications, training and payroll | Scheduling and personnel products | Training and certification tracking advertised |
| Equipment and station readiness | Inventory, building inspections and rig checks are outside this project's current scope | Advertises equipment, maintenance, inventory and checklists | Fleet and field-readiness products | Inventory, equipment checks and maintenance advertised |
| Maps and situational displays | Agency maps, GIS imports, drawing, weather/traffic context, dashboards, cameras and remote content; large GIS imports remain under test | Advertises preplans, hydrants, GPS tracking and station dashboards | Community-risk and operational information products | Mapping, preplans, mobile response and AVL within the Tyler suite |
| Damage assessment and recovery | Field assessments, photographs, review, street sheets and Google Sheets export; template refinements remain | Not established by sources reviewed | Not established by sources reviewed | Not established by sources reviewed |
| Documents and agreements | Document Library, revisions, approvals, agreements and agency access | Advertises documents, forms, messaging and tasks | Product-specific capabilities need confirmation | Product-specific capabilities need confirmation |
| Deployment responsibility | Self-hosted PHP/MySQL; installation owner handles updates, backups, security and support | Vendor-hosted platform | Vendor-hosted platform | Cloud-based suite |

Vendor columns summarize [Station Boss's feature catalog](https://stationboss.net/features/), [ESO's Fire Platform](https://www.eso.com/software/fire), [Tyler's Fire & EMS offerings](https://www.tylertech.com/solutions/courts-public-safety/public-safety/fire-ems), and [Tyler's Emergency Networking module overview](https://empower.tylertech.com/rs/015-NUU-525/images/Emergency_Networking_Flyer.pdf). “Not established” means the reviewed sources did not establish the capability; it does not mean the vendor lacks it. Features across the wider Tyler portfolio are not necessarily included in an Emergency Networking subscription.

## Ops Hub's useful identity

- Coordinate EMA, fire, EMS, CERT and other participating organizations around shared incidents while retaining agency ownership.
- Bring Active911 calls and pager recordings into a common operational picture.
- Combine GIS, damage assessments, weather, closures, cameras and agency dashboards.
- Carry work beyond dispatch into SITREPs, agreements and recovery documentation.
- Support modular deployments and agency branding on jurisdiction-controlled hosting.

These are useful directions and implemented capabilities with varying verification status, not claims that commercial products cannot do the same things.

## Current gaps

The commercial products advertise broader department administration and reporting: clinical patient records, national reporting, certifications, schedules, equipment readiness and analytics. Ops Hub is not currently positioned as a replacement for a full fire RMS or ePCR deployment.

Reliability across complete workflows is a major remaining acceptance requirement. Recent testing includes provider-token behavior, GIS request limits, export formatting, permissions and mobile usability. A working feature does not establish dependable operation across every agency, device and installation. No comparative security, uptime, total-cost or support-quality assessment has been performed.

## Recommended direction

Finish Ops Hub as a coordination layer that can work alongside specialist records systems:

1. Make integration health clear: actionable errors, predictable retries and recovery for Active911, pager audio, GIS and Google.
2. Test mobile field workflows: short forms, reachable controls, clear agency/incident context and offline damage-assessment recovery.
3. Improve incident timelines: distinguish source call time, receipt time and incident creation time; add unit responses when authorized provider access is available.
4. Make installation and recovery repeatable: module selection, backup/restore and upgrade testing.
5. Design supported data exchange so departments can share selected records without duplicate entry.

Example: a department completes its official fire/EMS report in its existing system and shares selected incident information with EMA through Ops Hub. That exchange requires supported APIs or exports, explicit ownership and authorized access; it has not been implemented merely by documenting this comparison.

This reference does not authorize new modules or change project scope. See [Project Intent](PROJECT-INTENT.md), [Roadmap](ROADMAP.md) and [NERIS boundaries](NERIS-COMPATIBILITY.md) for governing decisions. Refresh the comparison before relying on it for procurement or public product claims.
