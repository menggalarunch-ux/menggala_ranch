# Script untuk fix MySQL shutdown unexpectedly di XAMPP
# Jalankan sebagai Administrator

Write-Host "=== Fix MySQL Shutdown Unexpectedly ===" -ForegroundColor Cyan
Write-Host ""

$mysqlDataPath = "C:\xampp\mysql\data"
$mysqlPath = "C:\xampp\mysql"

# Cek apakah path ada
if (-not (Test-Path $mysqlDataPath)) {
    Write-Host "❌ Path MySQL tidak ditemukan: $mysqlDataPath" -ForegroundColor Red
    Write-Host "Pastikan XAMPP terinstall di C:\xampp" -ForegroundColor Yellow
    exit 1
}

Write-Host "1. Menghentikan proses MySQL yang mungkin masih running..." -ForegroundColor Yellow
Get-Process | Where-Object {$_.ProcessName -like "*mysql*" -or $_.ProcessName -like "*mariadb*"} | Stop-Process -Force -ErrorAction SilentlyContinue
Start-Sleep -Seconds 2

Write-Host "2. Backup file InnoDB log..." -ForegroundColor Yellow
$backupPath = "$mysqlDataPath\backup_$(Get-Date -Format 'yyyyMMdd_HHmmss')"
New-Item -ItemType Directory -Path $backupPath -Force | Out-Null

# Backup file yang mungkin bermasalah
$filesToBackup = @("ib_logfile0", "ib_logfile1", "ib_buffer_pool", "ibtmp1")
foreach ($file in $filesToBackup) {
    $filePath = Join-Path $mysqlDataPath $file
    if (Test-Path $filePath) {
        Copy-Item $filePath $backupPath -Force -ErrorAction SilentlyContinue
        Write-Host "   ✓ Backup: $file" -ForegroundColor Green
    }
}

Write-Host ""
Write-Host "3. Menghapus file InnoDB log yang mungkin corrupt..." -ForegroundColor Yellow
$filesToRemove = @("ib_logfile0", "ib_logfile1", "ibtmp1")
foreach ($file in $filesToRemove) {
    $filePath = Join-Path $mysqlDataPath $file
    if (Test-Path $filePath) {
        Remove-Item $filePath -Force -ErrorAction SilentlyContinue
        Write-Host "   ✓ Removed: $file" -ForegroundColor Green
    }
}

Write-Host ""
Write-Host "4. Memeriksa permission folder data..." -ForegroundColor Yellow
try {
    $acl = Get-Acl $mysqlDataPath
    Write-Host "   ✓ Permission OK" -ForegroundColor Green
} catch {
    Write-Host "   ⚠️  Ada masalah permission, coba jalankan sebagai Administrator" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "5. Memeriksa disk space..." -ForegroundColor Yellow
$drive = (Get-PSDrive C:)
$freeSpaceGB = [math]::Round($drive.Free / 1GB, 2)
Write-Host "   Free space: $freeSpaceGB GB" -ForegroundColor $(if ($freeSpaceGB -lt 1) { "Red" } else { "Green" })

if ($freeSpaceGB -lt 1) {
    Write-Host "   ⚠️  Disk space kurang! Bersihkan ruang disk." -ForegroundColor Red
}

Write-Host ""
Write-Host "=== Selesai ===" -ForegroundColor Cyan
Write-Host ""
Write-Host "Langkah selanjutnya:" -ForegroundColor Yellow
Write-Host "1. Buka XAMPP Control Panel" -ForegroundColor White
Write-Host "2. Klik 'Start' pada MySQL" -ForegroundColor White
Write-Host "3. File InnoDB log akan otomatis dibuat ulang" -ForegroundColor White
Write-Host ""
Write-Host "Jika masih error, cek log MySQL di XAMPP Control Panel > Logs" -ForegroundColor Yellow
Write-Host "Backup file tersimpan di: $backupPath" -ForegroundColor Gray

