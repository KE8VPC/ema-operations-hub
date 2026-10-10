# River gauge pages update

Extract this package into the site root. No database migration is required.

- River gauges shows gauge titles and the latest saved readings only. Select a title to open that gauge.
- The individual gauge page contains graphs, graph date filters, Check this gauge now, older USGS imports, local manual observations, and deletion.
- Module administration > River gauge administration contains Add a gauge and the protected USGS connection and shared automatic checks.
- Existing view, management, agency ownership, Site Administrator provider permissions, and module activation checks remain enforced.
- No saved gauge or reading is removed. Main-list views skip graph-history queries.

Validation: PHP syntax and 27 local database/controller checks passed, including page content separation and unauthorized detail/administration access. Hosted and mobile visual acceptance follow upload.
