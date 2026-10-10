# Module view and vendor cleanup

Upload into the existing site root. No migration. Assumes the previous performance/source cleanup was uploaded.

Module full-page and partial renderers now share the same enabled-module and path validation helper. Existing access checks, path restrictions, output escaping and rendering behavior are preserved. Compatibility wrappers remain because they are still used. PHP lint and 12 full/partial render and boundary checks passed.

Removed 45 bundled TinyMCE TypeScript definition files (403405 bytes). This PHP application has no TypeScript build and loads the compiled JavaScript editor. JavaScript, CSS and license notices remain. These are development type definitions, not browser dependencies.

The optional hosted cleanup list includes the previously removed files plus this pass. Uploading does not delete hosted files. Use only the exact listed paths; never remove minified assets, license files, configuration, storage or module data.

After upload, check an enabled module page, dashboard tile content and email editor. Hosted browser acceptance remains pending.
