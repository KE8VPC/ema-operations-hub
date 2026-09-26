$ErrorActionPreference = 'Stop'
$repo = [IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files = @(
    '.htaccess',
    'robots.txt',
    'docs/AGENCY-DOCUMENT-LIBRARY-0.4.0-ALPHA.md',
    'docs/ROADMAP.md',
    'modules/agency-procedures/module.json',
    'modules/agency-procedures/routes.php',
    'modules/agency-procedures/health.php',
    'modules/agency-procedures/Views/manage.php',
    'modules/agency-procedures/Views/index.php',
    'modules/agency-procedures/Views/view.php',
    'modules/agency-procedures/migrations/007_document_approval_workflow.sql',
    'modules/agency-procedures/migrations/008_document_approval_workflow_milestone.sql',
    'modules/agency-procedures/src/Controllers/ProcedureController.php',
    'modules/agency-procedures/src/Controllers/ReaderController.php',
    'modules/agency-procedures/src/DocumentFiles.php',
    'modules/agency-procedures/src/Procedures.php'
)
$out = Join-Path $repo 'outputs'; New-Item -ItemType Directory $out -Force | Out-Null
$zipPath = Join-Path $out ('ema-operations-hub-agency-document-library-0.4.0-alpha-ftp-' + (Get-Date -Format 'yyyyMMdd-HHmmss') + '.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [IO.Compression.ZipFile]::Open($zipPath, 'Create')
try { foreach($rel in $files){$source=Join-Path $repo $rel;if(-not [IO.File]::Exists($source)){throw "Missing package file: $rel"};[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$source,$rel)|Out-Null} } finally {$zip.Dispose()}
$verify=Join-Path $env:TEMP ('ema-document-library-040-'+[guid]::NewGuid().ToString('N'))
try {[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify);foreach($rel in $files){if((Get-FileHash(Join-Path $verify $rel)).Hash-ne(Get-FileHash(Join-Path $repo $rel)).Hash){throw "Extracted mismatch: $rel"}}}finally{if([IO.Directory]::Exists($verify)){[IO.Directory]::Delete($verify,$true)}}
$hash=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$hash+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$hash"
