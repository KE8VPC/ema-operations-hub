param([string]$Label = 'opshub-combined-update-20261025',[string]$BaseRef = 'HEAD')
$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
if ($Label -notmatch '^opshub-[a-zA-Z0-9.-]+$') { throw 'Invalid package label.' }
$output = Join-Path $repo 'outputs'
New-Item -ItemType Directory -Path $output -Force | Out-Null
$archivePath = Join-Path $output ($Label + '.zip')
if (Test-Path -LiteralPath $archivePath) { throw 'Package already exists; choose a new label.' }
if ($BaseRef -notmatch '^(HEAD|[0-9a-fA-F]{7,40})$') { throw 'Use HEAD or a commit hash for the package baseline.' }
& git -C $repo rev-parse --verify ($BaseRef + '^{commit}') | Out-Null
if ($LASTEXITCODE -ne 0) { throw 'The package baseline is not a commit.' }
$changed = @(& git -C $repo diff --name-only --diff-filter=ACMRT $BaseRef)
$untracked = @(& git -C $repo ls-files --others --exclude-standard)
if ($LASTEXITCODE -ne 0) { throw 'Could not inventory Git working-tree changes.' }
$allowExtensions = @('.php','.sql','.json','.css','.js','.txt','.svg','.png','.jpg','.webp','.ico','.woff','.woff2','.webmanifest','.map','.html','.ts','.sqlite')
$files = @($changed + $untracked | Sort-Object -Unique | Where-Object {
    ($_ -match '^(app|modules|plugins|public)/' -or $_ -match '^database/migrations/[0-9]+_[a-z0-9_]+\.sql$') -and
    [IO.Path]::GetExtension($_) -in $allowExtensions -and
    ($_ -notmatch '(?i)(^|/)(storage|uploads|cache|backups|logs|node_modules|vendor)(/|$)|\.(bak|tmp|zip|log)$' -or $_ -match '^public/assets/vendor/bootstrap-5\.3\.8/(bootstrap\.min\.css(?:\.map)?|bootstrap\.bundle\.min\.js(?:\.map)?|LICENSE\.txt|POPPER-LICENSE\.txt|manifest\.json)$')
})
$files = @($files + 'modules/weather/data/nws-county-areas-oh.json' + 'modules/weather/data/weather-resources.sqlite' | Sort-Object -Unique)
if ($files -notcontains 'modules/weather/data/weather-resources.sqlite') { throw 'The immutable Weather catalog is missing from the update.' }
if ($files.Count -lt 20) { throw 'The cumulative runtime update inventory is unexpectedly small.' }
foreach ($rel in $files) {
    $source = Join-Path $repo $rel
    if (!(Test-Path -LiteralPath $source -PathType Leaf)) { throw "Missing update file: $rel" }
    if ((Get-Item -LiteralPath $source).Attributes -band [IO.FileAttributes]::ReparsePoint) { throw "Refusing linked update file: $rel" }
}
$catalogPath = Join-Path $repo 'modules/weather/data/weather-resources.sqlite'
$headerBytes = [IO.File]::ReadAllBytes($catalogPath)
if ($headerBytes.Length -lt 100 -or [Text.Encoding]::ASCII.GetString($headerBytes[0..15]) -cne "SQLite format 3`0") { throw 'Weather catalog signature is invalid.' }
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [IO.Compression.ZipFile]::Open($archivePath,'Create')
try { foreach ($rel in $files) { [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $repo $rel),$rel,[IO.Compression.CompressionLevel]::Optimal) | Out-Null } } finally { $zip.Dispose() }
$manifest = @($files | ForEach-Object { [ordered]@{path=$_;bytes=(Get-Item -LiteralPath (Join-Path $repo $_)).Length;sha256=(Get-FileHash -LiteralPath (Join-Path $repo $_) -Algorithm SHA256).Hash.ToLowerInvariant()} })
$zip = [IO.Compression.ZipFile]::OpenRead($archivePath)
try {
    if ($zip.Entries.Count -ne $files.Count) { throw 'ZIP entry count mismatch.' }
    foreach ($entry in $zip.Entries) {
        if ($entry.FullName -match '\\|(^|/)\.\.(/|$)|^/|:' ) { throw 'Unsafe ZIP entry path.' }
        $expected = $manifest | Where-Object { $_.path -ceq $entry.FullName }
        if (!$expected) { throw "Unexpected ZIP entry: $($entry.FullName)" }
        $stream = $entry.Open(); $hasher = [Security.Cryptography.SHA256]::Create()
        try { $hash = [Convert]::ToHexString($hasher.ComputeHash($stream)).ToLowerInvariant() } finally { $stream.Dispose(); $hasher.Dispose() }
        if ($hash -ne $expected.sha256 -or $entry.Length -ne $expected.bytes) { throw "ZIP content mismatch: $($entry.FullName)" }
    }
} finally { $zip.Dispose() }
$sha = (Get-FileHash -LiteralPath $archivePath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($archivePath+'.sha256',$sha+'  '+[IO.Path]::GetFileName($archivePath)+[Environment]::NewLine)
[IO.File]::WriteAllText($archivePath+'.manifest.json',($manifest | ConvertTo-Json -Depth 3))
$instructions = @'
OPSHUB cumulative update — extract the ZIP contents directly into the existing OPSHUB site root, preserving relative paths.

This package contains the runtime files listed in its manifest, plus the immutable Weather resource catalogs. Review the manifest for included SQL migrations. If present, apply Core updates through System updates before module updates; uploading files does not execute SQL. Preserve config/app.php and all storage/runtime data, and back up the database and site before replacing files. For the single-agency monitoring update, open Module administration > Weather to configure Alerts, Wind and conditions, CoCoRaHS, and River gauges. Utility outage settings remain in their module administration page. Explicitly enable and save automatic checks where wanted: this also updates the scheduled task. Polling is not enabled merely by uploading this package. Enabled jobs require hosting cron or enabled visitor-triggered scheduling. Disabled-module tasks are hidden; paused tasks for enabled modules keep their settings links.

Use an update package on an existing installation. Use a separately built clean-install ZIP only for an empty destination and database. Existing multi-agency data is not converted or deleted by this update. New installations support one agency.

The optional-existing-cleanup.php file is NOT part of the ZIP. Only if opshub-cleanup-once-20261010.php still exists at the site root, replace that existing file with the optional file under its original name (or remove the obsolete one-time tool). Do not introduce the cleanup utility to an installation that no longer has it. It now requires completed mandatory MFA enrollment before inspection or cleanup.

Hosted MySQL, authenticated browser checks and production backup/apply acceptance remain pending. No deployment or migration was performed by this build. Apply only the migrations included in the package manifest, in the documented Core-before-module order. A package containing no SQL needs no additional schema migration. The optional Agency API sharing preparation module remains configuration-only; data exchange is disabled.
'@
Copy-Item -LiteralPath (Join-Path $repo 'opshub-cleanup-once-20261010.php') -Destination (Join-Path $output ($Label+'-optional-existing-cleanup.php'))
[IO.File]::WriteAllText((Join-Path $output ($Label+'-INSTALL.txt')),$instructions+[Environment]::NewLine)
Write-Output "ARCHIVE=$archivePath"
Write-Output "FILES=$($files.Count) BYTES=$((Get-Item $archivePath).Length) SHA256=$sha"
