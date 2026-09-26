$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files = @(
    '.htaccess',
    'robots.txt',
    'docs/ROADMAP.md',
    'docs/STABLE-RELEASES-DAMAGE-PAGER-2026-09-26.md',
    'modules/damage-assessment/module.json',
    'modules/damage-assessment/migrations/008_stable_release.sql',
    'plugins/pager-audio/plugin.json',
    'plugins/pager-audio/migrations/006_stable_release.sql'
)
$out = Join-Path $repo 'outputs'
New-Item -ItemType Directory -Path $out -Force | Out-Null
$zipPath = Join-Path $out ('ema-operations-hub-damage-pager-stable-release-ftp-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [IO.Compression.ZipFile]::Open($zipPath, 'Create')
try {
    foreach ($rel in $files) {
        $source = Join-Path $repo $rel
        if (!(Test-Path -LiteralPath $source -PathType Leaf)) { throw "Missing package file: $rel" }
        [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $source, $rel) | Out-Null
    }
} finally { $zip.Dispose() }
$verify = Join-Path $env:TEMP ('ema-stable-damage-pager-' + [guid]::NewGuid().ToString('N'))
try {
    [IO.Compression.ZipFile]::ExtractToDirectory($zipPath, $verify)
    foreach ($rel in $files) {
        if ((Get-FileHash -LiteralPath (Join-Path $verify $rel)).Hash -ne (Get-FileHash -LiteralPath (Join-Path $repo $rel)).Hash) { throw "Extracted mismatch: $rel" }
    }
} finally {
    if ([IO.Directory]::Exists($verify)) { [IO.Directory]::Delete($verify, $true) }
}
$hash = (Get-FileHash -LiteralPath $zipPath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($zipPath + '.sha256', $hash + '  ' + [IO.Path]::GetFileName($zipPath) + [Environment]::NewLine)
"ARCHIVE=$zipPath"
"FILES=$($files.Count) SHA256=$hash"
