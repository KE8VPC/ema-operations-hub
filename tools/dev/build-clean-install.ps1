param([switch]$StageOnly,[switch]$InventoryOnly,[string]$Label = 'opshub-clean-install')
$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
if($Label -notmatch '^(ema-operations-hub|opshub)-[a-zA-Z0-9.-]+$'){throw 'Invalid package label.'}
$output = Join-Path $repo 'outputs'
$stage = Join-Path $output ($label + '-files')
if (!$InventoryOnly) {
    if (Test-Path -LiteralPath $stage) { throw 'Output already exists; choose a new build timestamp.' }
    New-Item -ItemType Directory -Path $stage -Force | Out-Null
}
$paths = [Collections.Generic.List[string]]::new()
foreach ($dir in @('app','database','modules','plugins','public','themes')) {
    foreach ($f in (Get-ChildItem -LiteralPath (Join-Path $repo $dir) -Recurse -File -Force)) {
        $rel = [IO.Path]::GetRelativePath($repo,$f.FullName).Replace('\','/')
        if ($rel -like 'modules/developer-example/*' -or $rel -like 'modules/epcr/*') { continue }
        if ($f.Extension -eq '.md' -and $f.Name -notmatch '(?i)^(licen[sc]e|notice|copying)([-.]|$)') { continue }
        if ($rel -eq 'public/neris-actions-preview.html') { continue }
        if ($f.Attributes -band [IO.FileAttributes]::ReparsePoint) { throw "Refusing linked file: $rel" }
        $isImmutableCatalog = $rel -cin @('modules/weather/data/weather-resources.sqlite','modules/hazmat/data/epa-list-of-lists.sqlite')
        $isPinnedLicense = $rel -ceq 'app/Libraries/WebAuthn/LICENSE'
        if ($f.Name -ne '.htaccess' -and $f.Extension -notin @('.php','.sql','.json','.css','.md','.js','.txt','.svg','.png','.jpg','.webp','.ico','.woff','.woff2','.webmanifest','.map','.html','.ts') -and -not $isImmutableCatalog -and -not $isPinnedLicense) { throw "Unreviewed file type: $rel" }
        if ($isImmutableCatalog) {
            $header = [Text.Encoding]::ASCII.GetString([IO.File]::ReadAllBytes($f.FullName)[0..15])
            if ($header -cne "SQLite format 3`0") { throw "Resource catalog is not a valid SQLite database header: $rel" }
        }
        if ($rel -match '(?i)(^|/)(storage|uploads|cache|backups|logs|node_modules|vendor)(/|$)|\.(bak|tmp|zip|log)$' -and $rel -notmatch '^public/assets/vendor/(tinymce|maplibre-6\.4\.1|bootstrap-5\.3\.8)/') { throw "Private/generated path: $rel" }
        $paths.Add($rel)
    }
}
# Essential operational documentation only. Development history stays in Git.
foreach ($rel in @('index.php','.htaccess','robots.txt','site.webmanifest','config/defaults.php','config/.htaccess','storage/.htaccess','storage/cache/.gitkeep','storage/logs/.gitkeep','storage/uploads/.gitkeep','tools/.htaccess','tools/import-gis-snapshots.php','tools/process-email-queue.php','tools/run-scheduled-jobs.php','tools/admin-recovery.php','tools/modules.php','tools/poll-weather-alerts.php','tools/purge-pager-audio.php','tools/reconcile-pager-audio.php','tools/scan-pager-audio.php','tools/restore-site-backup.php','tools/recover-application-update.php','tools/run-application-update.php','docs/APPLICATION-UPDATES.md','docs/UPDATE-ROLLOUT-HANDOFF.md','INSTALL.md','README.md','docs/HOSTING.md','docs/UPGRADING.md','docs/DATA-BACKUPS.md','docs/ACCOUNT-AND-ROLE-TRANSFER.md','docs/THIRD-PARTY-NOTICES.md')) { $paths.Add($rel) }
$sourceOverrides = @{ 'README.md' = 'docs/DISTRIBUTION-README.md'; 'docs/UPGRADING.md' = 'docs/DISTRIBUTION-UPGRADING.md' }
$manifest = @()
foreach ($rel in ($paths | Sort-Object -Unique)) {
    $sourceRel = if ($sourceOverrides.ContainsKey($rel)) { $sourceOverrides[$rel] } else { $rel }
    $source = Join-Path $repo $sourceRel
    if (!(Test-Path -LiteralPath $source -PathType Leaf)) { throw "Missing required file: $rel" }
    if ((Get-Item -LiteralPath $source).Length -eq 0 -and $rel -notlike '*/.gitkeep') { throw "Empty runtime file: $rel" }
    $destination = Join-Path $stage $rel
    if (!$InventoryOnly) {
        New-Item -ItemType Directory -Path (Split-Path $destination) -Force | Out-Null
        Copy-Item -LiteralPath $source -Destination $destination
    }
    $manifest += [ordered]@{path=$rel;bytes=(Get-Item -LiteralPath $source).Length;sha256=(Get-FileHash -LiteralPath $source -Algorithm SHA256).Hash.ToLowerInvariant()}
}
if ($manifest.Count -lt 250) { throw 'Incomplete source inventory.' }
if ($InventoryOnly) { $manifest | ConvertTo-Json -Depth 3; exit }
if ($StageOnly) { Write-Output $stage; exit }
$archivePath = Join-Path $output ($label + '.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [IO.Compression.ZipFile]::Open($archivePath,'Create')
try { foreach ($entry in $manifest) { [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $stage $entry.path),$entry.path,[IO.Compression.CompressionLevel]::Optimal) | Out-Null } } finally { $zip.Dispose() }
$zip = [IO.Compression.ZipFile]::OpenRead($archivePath)
try {
    if ($zip.Entries.Count -ne $manifest.Count) { throw 'ZIP entry count mismatch.' }
    $seen = @{}
    foreach ($entry in $zip.Entries) {
        if ($entry.FullName -match '\\|(^|/)\.\.(/|$)|^/|:' -or $seen.ContainsKey($entry.FullName.ToLowerInvariant())) { throw 'Unsafe/duplicate ZIP path.' }
        $seen[$entry.FullName.ToLowerInvariant()] = $true
        $expected = $manifest | Where-Object { $_.path -ceq $entry.FullName }
        $stream = $entry.Open(); $hasher = [Security.Cryptography.SHA256]::Create()
        try { $hash = [Convert]::ToHexString($hasher.ComputeHash($stream)).ToLowerInvariant() } finally { $stream.Dispose(); $hasher.Dispose() }
        if ($hash -ne $expected.sha256 -or $entry.Length -ne $expected.bytes) { throw "ZIP content mismatch: $($entry.FullName)" }
    }
} finally { $zip.Dispose() }
$sha = (Get-FileHash -LiteralPath $archivePath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($archivePath+'.sha256', $sha+'  '+[IO.Path]::GetFileName($archivePath)+[Environment]::NewLine)
[IO.File]::WriteAllText($archivePath+'.manifest.json',($manifest | ConvertTo-Json -Depth 3))
Write-Output "ARCHIVE=$archivePath"
Write-Output "FILES=$($manifest.Count) BYTES=$((Get-Item $archivePath).Length) SHA256=$sha"
