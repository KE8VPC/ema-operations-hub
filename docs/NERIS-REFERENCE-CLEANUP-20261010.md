# NERIS reference cleanup

Removed duplicate Core reference files after verifying byte equality with every retained module copy. Runtime module data paths are unchanged. Updated five guides and two development tools to the module data location. Compatibility bridges remain because existing controllers, views and integrations still use them. No database migration is required.

Removed 1218171 bytes in 16 files. An overwrite upload does not delete hosted copies; optionally delete only the files listed in OPTIONAL-HOSTED-CLEANUP-20261010.txt. Do not delete the module data directory or Core compatibility PHP files.

Verification: all retained JSON parsed successfully; retained copies exactly match removed files. Hosted NERIS form acceptance remains a separate check.
