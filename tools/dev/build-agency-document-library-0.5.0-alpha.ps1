$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files = @(
 'docs/AGENCY-DOCUMENT-LIBRARY-0.5.0-ALPHA.md',
 'docs/ROADMAP.md',
 'modules/agency-procedures/module.json',
 'modules/agency-procedures/routes.php',
 'modules/agency-procedures/navigation.php',
 'modules/agency-procedures/health.php',
 'modules/agency-procedures/migrations/009_agreement_management.sql',
 'modules/agency-procedures/migrations/010_agreement_management_milestone.sql',
 'modules/agency-procedures/Views/agreements.php',
 'modules/agency-procedures/src/AgreementMetadata.php',
 'modules/agency-procedures/src/Controllers/AgreementController.php',
 'modules/agency-procedures/src/Controllers/ProcedureController.php',
 'modules/agency-procedures/src/Controllers/ReaderController.php'
)
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory -Path $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-agency-document-library-0.5.0-alpha-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try{foreach($rel in $files){$source=Join-Path $repo $rel;if(!(Test-Path -LiteralPath $source -PathType Leaf)){throw "Missing package file: $rel"};[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$source,$rel)|Out-Null}}finally{$zip.Dispose()}
$verify=Join-Path $env:TEMP ('ema-document-library-050-'+[guid]::NewGuid().ToString('N'))
try{[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify);foreach($rel in $files){if((Get-FileHash -LiteralPath (Join-Path $verify $rel)).Hash-ne(Get-FileHash -LiteralPath (Join-Path $repo $rel)).Hash){throw "Extracted mismatch: $rel"}}}finally{if([IO.Directory]::Exists($verify)){[IO.Directory]::Delete($verify,$true)}}
$hash=(Get-FileHash -LiteralPath $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$hash+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$hash"
