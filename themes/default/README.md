# Default theme boundary

Version 1.2.4 introduces a validated theme manifest and a protected `themes/` directory. Existing production layouts remain in `app/Views/layouts/` during the module-foundation release to avoid changing working login, 2FA, operational, and print behavior at the same time as the loader architecture.

The next theme migration can move layouts and components here after regression tests establish an exact visual baseline. Themes control presentation only. They may not declare database migrations, permissions, authentication behavior, or business routes.
