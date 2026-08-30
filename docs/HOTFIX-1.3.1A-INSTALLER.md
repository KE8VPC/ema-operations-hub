# Installer Hotfix 1.3.1a

This hotfix corrects MySQL error 2014 during a fresh installation. Conditional migration statements can return a result set; the earlier installer did not consume and close that result before executing `DEALLOCATE PREPARE`.

The corrected runner enables MySQL query buffering, consumes every result set and rowset, and closes each statement cursor. The same correction is applied to the clean installer, Core migrations, and module/plugin migrations.

## FTP application

Upload the hotfix contents over the matching paths under the application directory. For `/emaops/`, the four files belong under `/emaops/app/`.

After uploading, use another new, empty MySQL database for setup. The failed first attempt created tables in the previously selected database; the installer deliberately refuses to overwrite them. Do not point setup at the old `/ema/` database.

Use:

```text
Base URL: https://www.auglaize.co/emaops
Base path: /emaops
```

The clean-install snapshot marked `r2` already contains this hotfix and is preferred when re-uploading the entire application.
