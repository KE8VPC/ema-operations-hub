$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files = @(
    'docs/ACTIVE911-CAD-0.5.0-ALPHA.md',
    'docs/ROADMAP.md',
    'modules/active911-cad/module.json',
    'modules/active911-cad/routes.php',
    'modules/active911-cad/health.php',
    'modules/active911-cad/Views/settings.php',
    'modules/active911-cad/migrations/006_provider_adapter_contract.sql',
    'modules/active911-cad/src/ProviderEnvelope.php',
    'modules/active911-cad/src/Controllers/CadAdminController.php',
    'modules/help-center/guides.php'
)
$out = Join-Path $repo 'outputs'; New-Item -ItemType Directory $out -Force | Out-Null
$zipPath = Join-Path $out ('ema-operations-hub-active911-cad-0.5.0-alpha-ftp-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [IO.Compression.ZipFile]::Open($zipPath, 'Create')
try { foreach($rel in $files){$source=Join-Path $repo $rel;if(-not [IO.File]::Exists($source)){throw "Missing package file: $rel"};[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$source,$rel)|Out-Null} } finally {$zip.Dispose()}
$verify=Join-Path $env:TEMP ('ema-active911-050-'+[guid]::NewGuid().ToString('N'))
try {[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify);foreach($rel in $files){if((Get-FileHash(Join-Path $verify $rel)).Hash-ne(Get-FileHash(Join-Path $repo $rel)).Hash){throw "Extracted mismatch: $rel"}}}finally{if([IO.Directory]::Exists($verify)){[IO.Directory]::Delete($verify,$true)}}
$hash=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$hash+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$hash"
