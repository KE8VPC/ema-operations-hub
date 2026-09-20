$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@(
 'modules/operational-map/module.json',
 'modules/operational-map/routes.php',
 'modules/operational-map/Views/hub.php',
 'modules/operational-map/Views/index.php',
 'modules/operational-map/Views/road-closures.php',
 'modules/operational-map/Views/road-closure-form.php',
 'modules/operational-map/src/MapData.php',
 'modules/operational-map/src/Controllers/RoadClosureController.php',
 'modules/operational-map/migrations/021_manual_road_closures.sql'
)
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-mapping-1.17.0-manual-road-closures-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try{foreach($rel in $files){[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $repo $rel),$rel)|Out-Null}}finally{$zip.Dispose()}
$read=[IO.Compression.ZipFile]::OpenRead($zipPath);try{if($read.Entries.Count-ne$files.Count){throw'Unexpected file count'}}finally{$read.Dispose()}
$verify=Join-Path $env:TEMP ('ema-manual-closures-'+[guid]::NewGuid().ToString('N'));[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify)
foreach($rel in $files){if((Get-FileHash(Join-Path $verify $rel)).Hash-ne(Get-FileHash(Join-Path $repo $rel)).Hash){throw'Extracted mismatch'}}
$hash=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$hash+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$hash"
