$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@('modules/situational-awareness/module.json','modules/situational-awareness/routes.php','modules/situational-awareness/src/IncidentSummary.php','modules/situational-awareness/src/Controllers/DashboardController.php','modules/situational-awareness/src/Controllers/DashboardAdminController.php','modules/situational-awareness/Views/admin.php','modules/situational-awareness/Views/grid.php','modules/situational-awareness/Views/incident-tile.php','modules/situational-awareness/Views/incident-refresh.php','docs/INCIDENT-SUMMARY-TILE.md')
$out=Join-Path $repo 'outputs'
New-Item -ItemType Directory -Path $out -Force | Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-situational-0.5.0-incident-summary-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try { foreach($rel in $files) {[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $repo $rel),$rel)|Out-Null} } finally {$zip.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($zipPath)
try {
 if($zip.Entries.Count -ne $files.Count){throw 'Unexpected file count'}
 foreach($entry in $zip.Entries){
  if($entry.FullName -cnotin $files -or $entry.Length -le 0){throw 'Invalid entry'}
  $stream=$entry.Open();$sha=[Security.Cryptography.SHA256]::Create()
  try{$actual=[Convert]::ToHexString($sha.ComputeHash($stream))}finally{$stream.Dispose();$sha.Dispose()}
  if($actual -ne (Get-FileHash -LiteralPath (Join-Path $repo $entry.FullName) -Algorithm SHA256).Hash){throw 'Content mismatch'}
 }
}finally{$zip.Dispose()}
$checksum=(Get-FileHash -LiteralPath $zipPath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($zipPath+'.sha256',$checksum+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath"
"FILES=$($files.Count) SHA256=$checksum"
