$ErrorActionPreference='Stop'
$repo=[IO.Path]::GetFullPath((Join-Path $PSScriptRoot '../..'))
$rel='database/migrations/059_operational_query_indexes.sql'
$source=Join-Path $repo $rel
$out=Join-Path $repo 'outputs';New-Item -ItemType Directory -Path $out -Force|Out-Null
$zipPath=Join-Path $out ('ema-operations-hub-core-1.3.46-migration-059-hotfix-'+(Get-Date -Format 'yyyyMMdd-HHmmss')+'.zip')
Add-Type -AssemblyName System.IO.Compression.FileSystem;$zip=[IO.Compression.ZipFile]::Open($zipPath,'Create');try{[IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip,$source,$rel)|Out-Null}finally{$zip.Dispose()}
$verify=Join-Path([IO.Path]::GetTempPath())('ema-059-'+[guid]::NewGuid().ToString('N'));[IO.Compression.ZipFile]::ExtractToDirectory($zipPath,$verify);if((Get-FileHash(Join-Path $verify $rel)).Hash-ne(Get-FileHash $source).Hash){throw'Extracted mismatch'}
$checksum=(Get-FileHash $zipPath -Algorithm SHA256).Hash.ToLowerInvariant();[IO.File]::WriteAllText($zipPath+'.sha256',$checksum+'  '+[IO.Path]::GetFileName($zipPath)+[Environment]::NewLine);"ARCHIVE=$zipPath";"FILES=1 SHA256=$checksum";"VERIFIED_EXTRACTION=$verify"
