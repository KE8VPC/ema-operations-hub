$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@('app/Core/Migrations.php','app/Controllers/HomeController.php','app/Views/dashboard.php','database/migrations/056_home_operational_workspace.sql','docs/HOME-OPERATIONAL-WORKSPACE.md')
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory -Path $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-1.3.43-home-workspace-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem;$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try{foreach($rel in $files){[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,(Join-Path $repo $rel),$rel)|Out-Null}}finally{$zip.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($zipPath)
try{if($zip.Entries.Count-ne$files.Count){throw 'Unexpected file count'};foreach($entry in $zip.Entries){if($entry.FullName-cnotin$files-or$entry.Length-le 0){throw 'Invalid entry'};$stream=$entry.Open();$sha=[Security.Cryptography.SHA256]::Create();try{$actual=[Convert]::ToHexString($sha.ComputeHash($stream))}finally{$stream.Dispose();$sha.Dispose()};if($actual-ne(Get-FileHash (Join-Path $repo $entry.FullName)-Algorithm SHA256).Hash){throw 'Content mismatch'}}}finally{$zip.Dispose()}
$verify=Join-Path ([IO.Path]::GetTempPath()) ('ema-dashboard-zip-'+[guid]::NewGuid().ToString('N'));[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify)
foreach($rel in $files){if((Get-FileHash (Join-Path $verify $rel)).Hash-ne(Get-FileHash (Join-Path $repo $rel)).Hash){throw 'Extracted mismatch'}}
$checksum=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$checksum+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine)
"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$checksum";"VERIFIED_EXTRACTION=$verify"
