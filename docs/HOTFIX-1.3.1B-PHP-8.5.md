# PHP 8.5 Installer Hotfix 1.3.1b

DreamHost PHP 8.5 deprecates `PDO::MYSQL_ATTR_USE_BUFFERED_QUERY` in favor of the newer namespaced driver constant. The application converts deprecations to exceptions, so database connection construction stopped before setup began.

The explicit buffering option has been removed. It is no longer needed because hotfix 1.3.1a consumes all returned rows and rowsets and closes each SQL statement cursor before the next migration statement.

Upload `app/Core/Database.php` over the matching file. If the preceding attempt failed only with the PHP 8.5 deprecation, it did not create tables and the same new database can be retried. Do not reuse the database affected by the earlier MySQL error 2014 attempt.
