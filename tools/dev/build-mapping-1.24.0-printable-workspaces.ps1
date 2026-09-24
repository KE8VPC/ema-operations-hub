$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@(
 'modules/operational-map/health.php',
 'modules/operational-map/module.json',
 'modules/operational-map/routes.php',
 'modules/operational-map/migrations/033_workspace_point_features.sql',
 'modules/operational-map/migrations/034_workspace_print_permission.sql',
 'modules/operational-map/src/Controllers/WorkspaceController.php',
 'modules/operational-map/src/Controllers/WorkspaceFeatureController.php',
 'modules/operational-map/Views/workspace-view.php',
 'modules/operational-map/Views/workspace-feature-form.php',
 'modules/operational-map/Views/workspace-print.php',
 'docs/OPERATIONAL-MAPPING-1.23.0-ALPHA.md',
 'docs/OPERATIONAL-MAPPING-1.24.0-ALPHA.md'
)
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-operational-mapping-1.24.0-alpha-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create');try{foreach($rel in $files){[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $repo $rel),$rel)|Out-Null}}finally{$zip.Dispose()}
$verify=Join-Path $env:TEMP ('ema-mapping-1240-'+[guid]::NewGuid().ToString('N'))
try{[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify);foreach($rel in $files){if((Get-FileHash(Join-Path $verify $rel)).Hash-ne(Get-FileHash(Join-Path $repo $rel)).Hash){throw'Extracted mismatch'}}}finally{if([IO.Directory]::Exists($verify)){[IO.Directory]::Delete($verify,$true)}}
$read=[IO.Compression.ZipFile]::OpenRead($zipPath);try{if($read.Entries.Count-ne$files.Count){throw'Unexpected file count'}}finally{$read.Dispose()}
$hash=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$hash+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$hash"
