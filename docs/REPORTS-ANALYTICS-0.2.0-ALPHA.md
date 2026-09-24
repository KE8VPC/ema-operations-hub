# Reports and Analytics 0.2.0-alpha

This update adds a chart-style selector to incident volume reports. Operators may display organization, incident-type, status, and priority breakdowns as horizontal bars, pie charts, donut charts, or data tables.

Pie and donut legends retain exact counts and percentages, each visual includes an accessible summary, and the table-only presentation provides a non-graphical alternative. The selected style is remembered in that browser. No external chart library, database migration, or milestone changelog entry is required.

## Acceptance

1. Confirm Reports and Analytics shows version `0.2.0-alpha`, zero pending migrations, and healthy status.
2. Run an incident report containing multiple categories.
3. Select Pie and confirm all four breakdowns change to pie charts with matching counts and percentages.
4. Select Donut, Table only, and Horizontal bar and confirm each presentation works.
5. Reload the page and confirm the selected chart style is retained.
6. Confirm changing the report filters updates the displayed values without changing access scope.
