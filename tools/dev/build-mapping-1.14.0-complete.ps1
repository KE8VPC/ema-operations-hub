$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@(
 'app/Views/incidents/show.php',
 'modules/weather-alerts/module.json','modules/weather-alerts/health.php','modules/weather-alerts/src/NwsAlertImporter.php','modules/weather-alerts/migrations/005_map_geometry.sql',
 'modules/operational-map/module.json','modules/operational-map/health.php','modules/operational-map/routes.php','modules/operational-map/navigation.php',
 'modules/operational-map/src/MapData.php','modules/operational-map/src/GisImporter.php','modules/operational-map/src/GisOverlay.php',
 'modules/operational-map/src/Controllers/MapController.php','modules/operational-map/src/Controllers/IncidentMapController.php','modules/operational-map/src/Controllers/GisController.php','modules/operational-map/src/Controllers/GisOverlayController.php',
 'modules/operational-map/Views/hub.php','modules/operational-map/Views/index.php','modules/operational-map/Views/hydrant-form.php','modules/operational-map/Views/incident-panel.php','modules/operational-map/Views/gis.php','modules/operational-map/Views/gis-overlay.php',
 'modules/operational-map/migrations/006_weather_alert_layer_changelog.sql','modules/operational-map/migrations/007_incident_detail_map_changelog.sql','modules/operational-map/migrations/008_viewport_gis_index.sql','modules/operational-map/migrations/009_gis_snapshot_archive_changelog.sql','modules/operational-map/migrations/010_road_closure_layer_changelog.sql','modules/operational-map/migrations/011_map_workspace_foundation_changelog.sql','modules/operational-map/migrations/012_incident_damage_workspace_changelog.sql','modules/operational-map/migrations/013_gis_reference_workspace_changelog.sql','modules/operational-map/migrations/014_gis_initial_extent_changelog.sql','modules/operational-map/migrations/015_mapping_workspace_completion.sql',
 'public/assets/incident-map.js','public/assets/gis-overlay.js',
 'docs/GIS-SNAPSHOT-IMPORTER.md','docs/WEATHER-ALERT-MAP-LAYER.md','docs/INCIDENT-DETAIL-MAP.md','docs/VIEWPORT-GIS-OVERLAYS.md','docs/ROAD-CLOSURE-MAP-LAYER.md','docs/MAP-WORKSPACES.md','docs/ROADMAP.md'
)
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory -Path $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-mapping-1.14.1-beta-weather-correction-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem;$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try{foreach($rel in $files){$path=Join-Path $repo $rel;if(!(Test-Path -LiteralPath $path)){throw "Missing package file: $rel"};[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$path,$rel)|Out-Null}}finally{$zip.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($zipPath);try{if($zip.Entries.Count-ne$files.Count){throw'Unexpected file count'};foreach($entry in $zip.Entries){if($entry.FullName-cnotin$files-or$entry.Length-le 0){throw'Invalid entry'};$stream=$entry.Open();$sha=[Security.Cryptography.SHA256]::Create();try{$actual=([BitConverter]::ToString($sha.ComputeHash($stream))).Replace('-','')}finally{$stream.Dispose();$sha.Dispose()};if($actual-ne(Get-FileHash(Join-Path $repo $entry.FullName)-Algorithm SHA256).Hash){throw'Content mismatch'}}}finally{$zip.Dispose()}
$verify=Join-Path([IO.Path]::GetTempPath())('ema-map-1140-'+[guid]::NewGuid().ToString('N'));[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify);foreach($rel in $files){if((Get-FileHash(Join-Path $verify $rel)).Hash-ne(Get-FileHash(Join-Path $repo $rel)).Hash){throw'Extracted mismatch'}}
$checksum=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$checksum+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine);"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$checksum";"VERIFIED_EXTRACTION=$verify"
