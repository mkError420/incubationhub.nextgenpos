param(
    [string]$OutputDir = $PSScriptRoot
)

$ProgressPreference = 'SilentlyContinue'
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$targetZip = Join-Path $OutputDir "cpanel_ready_upload.zip"
$tempZip = Join-Path $OutputDir "cpanel_temp.zip"

if (Test-Path $tempZip) {
    Remove-Item -Path $tempZip -Force -ErrorAction SilentlyContinue
}

$excludeList = @(
    '.git',
    'cpanel_ready_upload.zip',
    'cpanel_temp.zip',
    'temp_cpanel.zip',
    'build_cpanel_zip.ps1'
)

$itemsToZip = Get-ChildItem -Path $OutputDir -Force | Where-Object {
    $excludeList -notcontains $_.Name
}

Write-Host "Compressing $($itemsToZip.Count) items into $tempZip..."
$rootPath = [System.IO.Path]::GetFullPath($OutputDir).TrimEnd([char[]]@('\', '/'))
$archive = [System.IO.Compression.ZipFile]::Open(
    $tempZip,
    [System.IO.Compression.ZipArchiveMode]::Create
)
try {
    foreach ($item in $itemsToZip) {
        $files = if ($item.PSIsContainer) {
            Get-ChildItem -LiteralPath $item.FullName -File -Recurse
        } else {
            @($item)
        }

        foreach ($file in $files) {
            $entryName = $file.FullName.Substring($rootPath.Length)
            $entryName = $entryName.TrimStart([char[]]@('\', '/')).Replace('\', '/')
            [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
                $archive,
                $file.FullName,
                $entryName,
                [System.IO.Compression.CompressionLevel]::Optimal
            ) | Out-Null
        }
    }
} finally {
    $archive.Dispose()
}

if (Test-Path $targetZip) {
    Remove-Item -Path $targetZip -Force -ErrorAction SilentlyContinue
}

Move-Item -Path $tempZip -Destination $targetZip -Force
$zipInfo = Get-Item $targetZip
Write-Host "Successfully created $($targetZip) ($([math]::Round($zipInfo.Length / 1KB, 2)) KB)"
