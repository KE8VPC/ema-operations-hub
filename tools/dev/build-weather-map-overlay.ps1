$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@('modules/weather-alerts/module.json','modules/weather-alerts/health.php','modules/weather-alerts/src/NwsAlertImporter.php','modules/weather-alerts/migrations/005_map_geometry.sql','modules/operational-map/module.json','modules/operational-map/src/MapData.php','modules/operational-map/src/Controllers/MapController.php','modules/operational-map/Views/index.php','modules/operational-map/migrations/006_weather_alert_layer_changelog.sql','docs/WEATHER-ALERT-MAP-LAYER.md','docs/ROADMAP.md')
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory -Path $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-weather-map-1.6.0-alpha-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem;$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try{foreach($rel in $files){[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $repo $rel),$rel)|Out-Null}}finally{$zip.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($zipPath)
try{if($zip.Entries.Count-ne$files.Count){throw 'Unexpected file count'};foreach($entry in $zip.Entries){if($entry.FullName-cnotin$files-or$entry.Length-le 0){throw 'Invalid entry'};$stream=$entry.Open();$sha=[Security.Cryptography.SHA256]::Create();try{$actual=[Convert]::ToHexString($sha.ComputeHash($stream))}finally{$stream.Dispose();$sha.Dispose()};if($actual-ne(Get-FileHash (Join-Path $repo $entry.FullName)-Algorithm SHA256).Hash){throw 'Content mismatch'}}}finally{$zip.Dispose()}
$verify=Join-Path ([IO.Path]::GetTempPath()) ('ema-weather-map-'+[guid]::NewGuid().ToString('N'));[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify)
foreach($rel in $files){if((Get-FileHash (Join-Path $verify $rel)).Hash-ne(Get-FileHash (Join-Path $repo $rel)).Hash){throw 'Extracted mismatch'}}
$checksum=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$checksum+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$checksum";"VERIFIED_EXTRACTION=$verify"
