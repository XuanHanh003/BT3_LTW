# PHP Portable Auto Installer PowerShell Script
# Tự động tải và cài đặt PHP portable

$ErrorActionPreference = "Stop"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  PHP Portable Auto Installer" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Kiểm tra phiên bản Windows
$is64Bit = [Environment]::Is64BitOperatingSystem
$arch = if ($is64Bit) { "x64" } else { "x86" }
Write-Host "[INFO] Detected architecture: $arch" -ForegroundColor Yellow

# Tạo thư mục php nếu chưa có
$phpDir = Join-Path $PSScriptRoot "php"
if (-not (Test-Path $phpDir)) {
    New-Item -ItemType Directory -Path $phpDir | Out-Null
    Write-Host "[OK] Created php directory" -ForegroundColor Green
}

# URL tải PHP (sử dụng phiên bản 8.2 Thread Safe - ổn định)
$phpVersion = "8.2.13"
$phpUrl = "https://windows.php.net/downloads/releases/php-$phpVersion-Win32-vs16-$arch.zip"

# Nếu không tìm thấy, thử phiên bản mới hơn
$fallbackUrls = @(
    "https://windows.php.net/downloads/releases/php-8.3.0-Win32-vs16-$arch.zip",
    "https://windows.php.net/downloads/releases/php-8.1.27-Win32-vs16-$arch.zip"
)

$zipFile = Join-Path $env:TEMP "php-portable.zip"

function Download-PHP {
    param([string]$url)
    
    Write-Host "[INFO] Downloading PHP from: $url" -ForegroundColor Yellow
    Write-Host "This may take a few minutes..." -ForegroundColor Yellow
    
    try {
        $ProgressPreference = 'SilentlyContinue'
        Invoke-WebRequest -Uri $url -OutFile $zipFile -UseBasicParsing
        Write-Host "[OK] Download completed" -ForegroundColor Green
        return $true
    } catch {
        Write-Host "[ERROR] Failed to download: $_" -ForegroundColor Red
        return $false
    }
}

# Thử tải từ URL chính
$downloadSuccess = Download-PHP -url $phpUrl

# Nếu thất bại, thử các URL dự phòng
if (-not $downloadSuccess) {
    Write-Host "[INFO] Trying alternative download URLs..." -ForegroundColor Yellow
    foreach ($url in $fallbackUrls) {
        $downloadSuccess = Download-PHP -url $url
        if ($downloadSuccess) {
            break
        }
    }
}

if (-not $downloadSuccess) {
    Write-Host ""
    Write-Host "[ERROR] Could not download PHP automatically." -ForegroundColor Red
    Write-Host ""
    Write-Host "Please download manually:" -ForegroundColor Yellow
    Write-Host "  1. Visit: https://windows.php.net/download/" -ForegroundColor Yellow
    Write-Host "  2. Download: PHP 8.2 Thread Safe (TS) ZIP for $arch" -ForegroundColor Yellow
    Write-Host "  3. Extract to: $phpDir" -ForegroundColor Yellow
    Write-Host ""
    exit 1
}

# Giải nén file ZIP
Write-Host "[INFO] Extracting PHP..." -ForegroundColor Yellow
try {
    # Xóa nội dung cũ nếu có
    if (Test-Path $phpDir) {
        Get-ChildItem $phpDir | Remove-Item -Recurse -Force
    }
    
    # Giải nén
    Expand-Archive -Path $zipFile -DestinationPath $phpDir -Force
    Write-Host "[OK] Extraction completed" -ForegroundColor Green
    
    # Xóa file ZIP tạm
    Remove-Item $zipFile -Force
    Write-Host "[OK] Cleaned up temporary files" -ForegroundColor Green
    
} catch {
    Write-Host "[ERROR] Failed to extract: $_" -ForegroundColor Red
    if (Test-Path $zipFile) {
        Remove-Item $zipFile -Force
    }
    exit 1
}

# Kiểm tra cài đặt
$phpExe = Join-Path $phpDir "php.exe"
if (Test-Path $phpExe) {
    Write-Host ""
    Write-Host "[OK] PHP installation verified!" -ForegroundColor Green
    Write-Host ""
    & $phpExe -v
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host "  Installation completed successfully!" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Cyan
    exit 0
} else {
    Write-Host "[ERROR] php.exe not found after extraction" -ForegroundColor Red
    exit 1
}

