# Script Testing API Menggala Ranch
# PowerShell Script untuk Testing API

$baseUrl = "http://localhost:8000/api"
$headers = @{
    "Content-Type" = "application/json"
    "Accept" = "application/json"
}

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Testing Menggala Ranch API" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# 1. Test Register Customer
Write-Host "[1] Testing Register Customer..." -ForegroundColor Yellow
$registerBody = @{
    nama = "Test User"
    email = "test@example.com"
    no_hp = "081234567890"
    password = "password123"
    password_confirmation = "password123"
} | ConvertTo-Json

try {
    $registerResponse = Invoke-RestMethod -Uri "$baseUrl/register" -Method POST -Headers $headers -Body $registerBody
    Write-Host "✓ Register berhasil!" -ForegroundColor Green
    Write-Host "  Token: $($registerResponse.data.token.Substring(0, 20))..." -ForegroundColor Gray
    $token = $registerResponse.data.token
} catch {
    Write-Host "✗ Register gagal: $($_.Exception.Message)" -ForegroundColor Red
    $token = $null
}

Write-Host ""

# 2. Test Login Customer
Write-Host "[2] Testing Login Customer..." -ForegroundColor Yellow
$loginBody = @{
    email = "test@example.com"
    password = "password123"
} | ConvertTo-Json

try {
    $loginResponse = Invoke-RestMethod -Uri "$baseUrl/login/customer" -Method POST -Headers $headers -Body $loginBody
    Write-Host "✓ Login berhasil!" -ForegroundColor Green
    Write-Host "  Customer: $($loginResponse.data.customer.nama)" -ForegroundColor Gray
    $token = $loginResponse.data.token
} catch {
    Write-Host "✗ Login gagal: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# 3. Test Get Paket Wisata (Public)
Write-Host "[3] Testing Get Paket Wisata (Public)..." -ForegroundColor Yellow
try {
    $paketResponse = Invoke-RestMethod -Uri "$baseUrl/paket-wisata" -Method GET -Headers $headers
    Write-Host "✓ Get Paket Wisata berhasil!" -ForegroundColor Green
    Write-Host "  Total Paket: $($paketResponse.data.total)" -ForegroundColor Gray
} catch {
    Write-Host "✗ Get Paket Wisata gagal: $($_.Exception.Message)" -ForegroundColor Red
}

Write-Host ""

# 4. Test Get Profile (Protected - butuh token)
if ($token) {
    Write-Host "[4] Testing Get Profile (Protected)..." -ForegroundColor Yellow
    $authHeaders = $headers.Clone()
    $authHeaders["Authorization"] = "Bearer $token"
    
    try {
        $profileResponse = Invoke-RestMethod -Uri "$baseUrl/me" -Method GET -Headers $authHeaders
        Write-Host "✓ Get Profile berhasil!" -ForegroundColor Green
        Write-Host "  User: $($profileResponse.data.nama)" -ForegroundColor Gray
    } catch {
        Write-Host "✗ Get Profile gagal: $($_.Exception.Message)" -ForegroundColor Red
    }
} else {
    Write-Host "[4] Skipping Get Profile (no token)" -ForegroundColor Gray
}

Write-Host ""

# 5. Test Login Admin
Write-Host "[5] Testing Login Admin..." -ForegroundColor Yellow
$adminLoginBody = @{
    username = "admin"
    password = "admin123"
} | ConvertTo-Json

try {
    $adminLoginResponse = Invoke-RestMethod -Uri "$baseUrl/login/admin" -Method POST -Headers $headers -Body $adminLoginBody
    Write-Host "✓ Login Admin berhasil!" -ForegroundColor Green
    Write-Host "  Admin: $($adminLoginResponse.data.admin.nama)" -ForegroundColor Gray
    $adminToken = $adminLoginResponse.data.token
} catch {
    Write-Host "✗ Login Admin gagal: $($_.Exception.Message)" -ForegroundColor Red
    Write-Host "  (Ini normal jika admin belum dibuat)" -ForegroundColor Gray
    $adminToken = $null
}

Write-Host ""

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Testing Selesai!" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Akses Swagger UI di:" -ForegroundColor Yellow
Write-Host "  http://localhost:8000/api/documentation" -ForegroundColor Green
Write-Host ""

