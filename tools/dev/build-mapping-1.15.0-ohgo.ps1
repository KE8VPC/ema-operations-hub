$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$files=@(
 'app/Controllers/SystemController.php','app/Core/Scheduler.php','app/Core/SecretBox.php',
 'modules/operational-map/module.json','modules/operational-map/health.php','modules/operational-map/routes.php','modules/operational-map/navigation.php',
 'modules/operational-map/src/OhgoClient.php','modules/operational-map/src/OhgoImporter.php','modules/operational-map/src/Controllers/OhgoController.php',
 'modules/operational-map/Views/ohgo-settings.php','modules/operational-map/migrations/016_ohgo_provider_foundation.sql',
 'docs/OHGO-INTEGRATION-PLAN.md','docs/OHGO-FOUNDATION-1.15.0.md','docs/ROADMAP.md'
)
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory -Path $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-mapping-1.15.0-alpha-ohgo-foundation-ftp-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem;$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create')
try{foreach($rel in $files){$path=Join-Path $repo $rel;if(!(Test-Path -LiteralPath $path)){throw "Missing package file: $rel"};[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$path,$rel)|Out-Null}}finally{$zip.Dispose()}
$zip=[IO.Compression.ZipFile]::OpenRead($zipPath);try{if($zip.Entries.Count-ne$files.Count){throw'Unexpected file count'};foreach($entry in $zip.Entries){if($entry.FullName-cnotin$files-or$entry.Length-le 0){throw'Invalid entry'};$stream=$entry.Open();$sha=[Security.Cryptography.SHA256]::Create();try{$actual=([BitConverter]::ToString($sha.ComputeHash($stream))).Replace('-','')}finally{$stream.Dispose();$sha.Dispose()};if($actual-ne(Get-FileHash(Join-Path $repo $entry.FullName)-Algorithm SHA256).Hash){throw'Content mismatch'}}}finally{$zip.Dispose()}
$verify=Join-Path([IO.Path]::GetTempPath())('ema-ohgo-1150-'+[guid]::NewGuid().ToString('N'));[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify);foreach($rel in $files){if((Get-FileHash(Join-Path $verify $rel)).Hash-ne(Get-FileHash(Join-Path $repo $rel)).Hash){throw'Extracted mismatch'}}
$checksum=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$checksum+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine);"ARCHIVE=$zipPath";"FILES=$($files.Count) SHA256=$checksum";"VERIFIED_EXTRACTION=$verify"
