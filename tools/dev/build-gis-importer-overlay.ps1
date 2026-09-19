$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@(
 'app/Core/Scheduler.php',
 'modules/operational-map/module.json',
 'modules/operational-map/navigation.php',
 'modules/operational-map/routes.php',
 'modules/operational-map/health.php',
 'modules/operational-map/migrations/004_progressive_gis_snapshots.sql',
 'modules/operational-map/migrations/005_gis_overlay_changelog.sql',
 'modules/operational-map/src/GisOverlay.php',
 'modules/operational-map/src/Controllers/GisOverlayController.php',
 'modules/operational-map/Views/gis-overlay.php',
 'modules/operational-map/Views/index.php',
 'public/assets/gis-overlay.js',
 'modules/operational-map/src/GisCatalog.php',
 'modules/operational-map/src/GisClient.php',
 'modules/operational-map/src/GisProtocol.php',
 'modules/operational-map/src/GisImporter.php',
 'modules/operational-map/src/Controllers/GisController.php',
 'modules/operational-map/Views/gis.php',
 'tools/import-gis-snapshots.php',
 'docs/GIS-SNAPSHOT-IMPORTER.md'
)
$out=Join-Path $repo 'outputs'
New-Item -ItemType Directory -Path $out -Force | Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-mapping-1.5.1-alpha-gis-combined-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try{foreach($rel in $files){[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $repo $rel),$rel)|Out-Null}}finally{$zip.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($zipPath)
try{
 if($zip.Entries.Count -ne $files.Count){throw 'Unexpected file count'}
 foreach($entry in $zip.Entries){
  if($entry.FullName -cnotin $files -or $entry.Length -le 0){throw 'Invalid archive entry'}
  $stream=$entry.Open();$sha=[Security.Cryptography.SHA256]::Create()
  try{$actual=[Convert]::ToHexString($sha.ComputeHash($stream))}finally{$stream.Dispose();$sha.Dispose()}
  if($actual -ne (Get-FileHash -LiteralPath (Join-Path $repo $entry.FullName) -Algorithm SHA256).Hash){throw 'Archive content mismatch'}
 }
}finally{$zip.Dispose()}
$verificationPath=Join-Path ([IO.Path]::GetTempPath()) ('ema-gis-zip-check-'+[guid]::NewGuid().ToString('N'))
[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verificationPath)
foreach($rel in $files){if((Get-FileHash -LiteralPath (Join-Path $verificationPath $rel)).Hash -ne (Get-FileHash -LiteralPath (Join-Path $repo $rel)).Hash){throw 'Extracted content mismatch'}}
$checksum=(Get-FileHash -LiteralPath $zipPath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($zipPath+'.sha256',$checksum+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath"
"FILES=$($files.Count) SHA256=$checksum"
"VERIFIED_EXTRACTION=$verificationPath"
