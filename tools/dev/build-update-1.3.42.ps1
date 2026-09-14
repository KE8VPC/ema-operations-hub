$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@('app/Core/Migrations.php','app/Views/admin/scheduled-jobs.php','app/Views/dashboard.php','modules/help-center/Views/index.php','modules/help-center/Views/report.php','plugins/pager-audio/Views/settings.php','database/migrations/051_development_interface_cleanup.sql','docs/RELEASE-1.3.38.md','docs/DEVELOPMENT-UPDATER-PROPOSAL.md','app/Controllers/InstallerController.php','database/migrations/052_publish_existing_changelogs.sql','docs/RELEASE-1.3.39.md','app/Controllers/ChangelogController.php','app/Views/admin/changelog/form.php','app/Views/admin/changelog/index.php','app/Views/changelog/index.php','database/migrations/053_changelog_without_pins.sql','docs/RELEASE-1.3.40.md','plugins/pager-audio/src/FilenameDecoder.php','plugins/pager-audio/src/FilenameProfiles.php','plugins/pager-audio/src/PagerScanner.php','plugins/pager-audio/src/Controllers/FilenameProfileController.php','plugins/pager-audio/Views/filename-profiles.php','plugins/pager-audio/routes.php','plugins/pager-audio/plugin.json','plugins/pager-audio/health.php','database/migrations/054_filename_decoder_profiles.sql','docs/RELEASE-1.3.41.md','plugins/pager-audio/Views/index.php','plugins/pager-audio/src/Controllers/PagerAudioController.php','plugins/pager-audio/src/Controllers/MissingEntryController.php','plugins/pager-audio/src/MissingEntryRemoval.php','plugins/pager-audio/migrations/005_removed_missing_entries.sql','database/migrations/055_missing_audio_entry_cleanup.sql','docs/RELEASE-1.3.42.md')
$out=Join-Path $repo 'outputs'
New-Item -ItemType Directory -Path $out -Force | Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-1.3.42-missing-audio-cleanup-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem
$manifest=@()
$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try {
 foreach($rel in $files){
  $path=Join-Path $repo $rel
  if((Get-Item -LiteralPath $path).Length -le 0){throw "Empty file: $rel"}
  $manifest += [ordered]@{path=$rel;bytes=(Get-Item -LiteralPath $path).Length;sha256=(Get-FileHash -LiteralPath $path -Algorithm SHA256).Hash.ToLowerInvariant()}
  [IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$path,$rel,[IO.Compression.CompressionLevel]::Optimal)|Out-Null
 }
}finally{$zip.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($zipPath)
try {
 if($zip.Entries.Count -ne $files.Count){throw 'Unexpected ZIP entry count'}
 foreach($entry in $zip.Entries){
  if($entry.FullName -match '\\|\.\.|^/|:' -or $entry.FullName -notin $files){throw 'Unsafe ZIP entry'}
  $stream=$entry.Open();$hasher=[Security.Cryptography.SHA256]::Create()
  try{$hash=[Convert]::ToHexString($hasher.ComputeHash($stream)).ToLowerInvariant()}finally{$stream.Dispose();$hasher.Dispose()}
  $expected=$manifest|Where-Object {$_.path -ceq $entry.FullName}
  if($hash -ne $expected.sha256 -or $entry.Length -ne $expected.bytes){throw 'ZIP content mismatch'}
 }
}finally{$zip.Dispose()}
$sha=(Get-FileHash -LiteralPath $zipPath -Algorithm SHA256).Hash.ToLowerInvariant()
[IO.File]::WriteAllText($zipPath+'.sha256',$sha+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
[IO.File]::WriteAllText($zipPath+'.manifest.json',($manifest|ConvertTo-Json -Depth 3))
"ARCHIVE=$zipPath"
"FILES=$($files.Count) BYTES=$((Get-Item -LiteralPath $zipPath).Length) SHA256=$sha"
