$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files = @(
    'app/Core/Migrations.php',
    'database/migrations/076_sitrep_operational_context_milestone.sql',
    'docs/SITREP-OPERATIONAL-CONTEXT-ACCEPTANCE-20260926.md',
    'app/Controllers/SitrepController.php',
    'app/Core/SitrepOperationalContext.php',
    'app/Views/sitreps/linked-context.php',
    'app/Views/sitreps/operational-context.php',
    'modules/operational-map/src/MapData.php',
    'docs/SITREP-OPERATIONAL-CONTEXT.md',
    'docs/ROADMAP.md'
)
$outputDirectory = Join-Path $repo 'outputs'
New-Item -ItemType Directory -Path $outputDirectory -Force | Out-Null
$zipPath = Join-Path $outputDirectory ('ema-operations-hub-sitrep-context-ftp-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [IO.Compression.ZipFile]::Open($zipPath, 'Create')
try {
    foreach ($relativePath in $files) {
        $source = Join-Path $repo $relativePath
        if (!(Test-Path -LiteralPath $source -PathType Leaf)) { throw "Missing package file: $relativePath" }
        [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $source, $relativePath) | Out-Null
    }
} finally { $zip.Dispose() }
$zip = [IO.Compression.ZipFile]::OpenRead($zipPath)
try {
    if ($zip.Entries.Count -ne $files.Count) { throw 'Unexpected archive entry count.' }
    foreach ($entry in $zip.Entries) {
        if ($entry.FullName -cnotin $files) { throw "Unexpected archive entry: $($entry.FullName)" }
        $entryStream = $entry.Open()
        $sha = [Security.Cryptography.SHA256]::Create()
        try { $entryHash = [BitConverter]::ToString($sha.ComputeHash($entryStream)).Replace('-', '') }
        finally { $entryStream.Dispose(); $sha.Dispose() }
        if ($entryHash -ne (Get-FileHash -LiteralPath (Join-Path $repo $entry.FullName) -Algorithm SHA256).Hash) {
            throw "Archive content mismatch: $($entry.FullName)"
        }
    }
} finally { $zip.Dispose() }
$hash = (Get-FileHash -LiteralPath $zipPath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($zipPath + '.sha256', $hash + '  ' + [IO.Path]::GetFileName($zipPath) + [Environment]::NewLine)
"ARCHIVE=$zipPath"
"FILES=$($files.Count) SHA256=$hash"
