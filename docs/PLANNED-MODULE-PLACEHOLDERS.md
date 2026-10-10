# River Gauge Data and ePCR placeholders

Extract opshub-planned-module-placeholders-20261009.zip into the existing site root. No database migration is required.

Open System > Modules. Activate River Gauge Data and ePCR separately. They start disabled. Their cards appear on the main Home dashboard, independent of the Situational Awareness module. Select View planned features to read their information pages.

Site Administrators receive their information-view permissions during activation. For other roles, explicitly grant river_gauges.view and/or epcr.view through role settings after activation. These permissions expose only planning information. Disabled modules have no Home card or usable page, even for Site Administrators.

River Gauge Data lists future observations, trends, gauge locations, thresholds and mapping. It does not connect a provider, display measurements or generate alerts.

ePCR lists future patient-care workflows, access controls, review and integrations. It has no patient-entry form, patient database, clinical decision logic or reporting submission. Do not treat it as an operational ePCR system.

No cron jobs, provider requests, new operational tables or records are created. About lists the modules as placeholders. Help's old Running EMA Operations Hub label is corrected to Running OPSHUB.

Fifteen local discovery, activation, permission, rendering and deactivation checks passed. Hosted appearance remains to be checked after upload.
