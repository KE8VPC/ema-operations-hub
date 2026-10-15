# Architecture and security conventions

`index.php` is the only PHP web entry point. `app/` contains namespaced application code and views, `config/` contains defaults plus the generated local configuration, `database/` contains the initial schema, and `storage/` contains runtime-only logs, cache, and uploads. Root and defense-in-depth `.htaccess` files block direct access to all internal areas.

Routes are matched centrally in `App\Core\App`. Controllers enforce authentication and named permissions. Database access uses PDO prepared statements. Organization IDs are carried on users, audit records, and uploads so operational modules can apply agency-level query scoping. Any future agency-owned table should include `organization_id`, index it, and scope all non-system-administrator reads and writes to the signed-in user's organization.

Forms that change state must be POST requests and include `Csrf::field()`, followed by `Csrf::verify()` in the controller. Output must pass through `View::e()`. Passwords use `password_hash(PASSWORD_DEFAULT)` and `password_verify`; never encrypt or log passwords. Authentication failures are intentionally generic.

Uploads remain outside directly served assets. `UploadStorage` checks transport status, size, and allowed extension; obtains server-side MIME information; stores a random filename; applies restrictive permissions; computes SHA-256; and records ownership metadata. Downloads should be implemented through an authorized controller that streams the file with a safe `Content-Disposition` header.

Production keeps `app.debug` false. Unexpected exceptions receive a generic browser response and are written to protected daily files in `storage/logs`. Rotate or archive logs according to county retention policy and avoid placing sensitive case details in log context.

Core Search delegates to existing record scopes and module permissions before matching and limiting results. It does not maintain a cross-agency search index. Document search uses approved revision fields and metadata, so unpublished working copies do not become search results. HazMat composes existing reference and mapping tools; its own permission does not grant access to those dependencies. See [HazMat and Search](HAZMAT-AND-HUB-SEARCH.md).
