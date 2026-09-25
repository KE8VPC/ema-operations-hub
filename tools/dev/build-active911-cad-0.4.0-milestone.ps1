$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files = @(
    'database/migrations/075_active911_cad_routing_milestone.sql',
    'docs/ACTIVE911-CAD-0.3.0-ALPHA.md',
    'docs/ACTIVE911-CAD-0.4.0-ALPHA.md',
    'docs/ROADMAP.md',
    'modules/active911-cad/module.json',
    'modules/active911-cad/routes.php',
    'modules/active911-cad/health.php',
    'modules/active911-cad/Views/settings.php',
    'modules/active911-cad/migrations/003_multi_organization_connections.sql',
    'modules/active911-cad/migrations/004_shared_account_members.sql',
    'modules/active911-cad/migrations/005_offline_routing_decisions.sql',
    'modules/active911-cad/src/CadIngest.php',
    'modules/active911-cad/src/RouteResolver.php',
    'modules/active911-cad/src/Controllers/CadAdminController.php',
    'modules/help-center/guides.php'
)

$out = Join-Path $repo 'outputs'
New-Item -ItemType Directory $out -Force | Out-Null
$zipPath = Join-Path $out ('ema-operations-hub-active911-cad-0.4.0-alpha-milestone-ftp-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [IO.Compression.ZipFile]::Open($zipPath, 'Create')
try {
    foreach ($rel in $files) {
        $source = Join-Path $repo $rel
        if (-not [IO.File]::Exists($source)) { throw "Missing package file: $rel" }
        [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $source, $rel) | Out-Null
    }
} finally {
    $zip.Dispose()
}

$verify = Join-Path $env:TEMP ('ema-active911-040-' + [guid]::NewGuid().ToString('N'))
try {
    [IO.Compression.ZipFile]::ExtractToDirectory($zipPath, $verify)
    foreach ($rel in $files) {
        if ((Get-FileHash (Join-Path $verify $rel)).Hash -ne (Get-FileHash (Join-Path $repo $rel)).Hash) {
            throw "Extracted mismatch: $rel"
        }
    }
} finally {
    if ([IO.Directory]::Exists($verify)) { [IO.Directory]::Delete($verify, $true) }
}

$hash = (Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($zipPath + '.sha256', $hash + '  ' + [IO.Path]::GetFileName($zipPath) + [Environment]::NewLine)
"ARCHIVE=$zipPath"
"FILES=$($files.Count) SHA256=$hash"
