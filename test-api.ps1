# Test Script for DenilAppApi
# Run: .\test-api.ps1

$baseUrl = "http://192.168.18.169:8000/api"

Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "  DenilAppApi - API Testing Script" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""

# Test 1: Register
Write-Host "[1] Testing POST /register..." -ForegroundColor Yellow
$timestamp = Get-Date -Format "HHmmss"
$registerBody = @{
    name = "Test User $timestamp"
    email = "test$timestamp@example.com"
    password = "password123"
    password_confirmation = "password123"
    phone = "08123456789"
    address = "Test Address"
} | ConvertTo-Json

try {
    $registerResponse = Invoke-RestMethod -Uri "$baseUrl/register" -Method Post -Body $registerBody -ContentType "application/json"
    Write-Host "✅ Register Success!" -ForegroundColor Green
    Write-Host "   User: $($registerResponse.data.user.name)" -ForegroundColor Gray
    Write-Host "   Email: $($registerResponse.data.user.email)" -ForegroundColor Gray
    Write-Host "   Photo URL: $($registerResponse.data.user.photo_url)" -ForegroundColor Gray
    Write-Host "   Token: $($registerResponse.data.token.substring(0,20))..." -ForegroundColor Gray
    
    $token = $registerResponse.data.token
    $userId = $registerResponse.data.user.id
} catch {
    Write-Host "❌ Register Failed: $_" -ForegroundColor Red
    exit 1
}

Write-Host ""

# Test 2: Login
Write-Host "[2] Testing POST /login..." -ForegroundColor Yellow
$loginBody = @{
    email = "test$timestamp@example.com"
    password = "password123"
} | ConvertTo-Json

try {
    $loginResponse = Invoke-RestMethod -Uri "$baseUrl/login" -Method Post -Body $loginBody -ContentType "application/json"
    Write-Host "✅ Login Success!" -ForegroundColor Green
    Write-Host "   Token: $($loginResponse.data.token.substring(0,20))..." -ForegroundColor Gray
    
    $token = $loginResponse.data.token
} catch {
    Write-Host "❌ Login Failed: $_" -ForegroundColor Red
    exit 1
}

Write-Host ""

# Test 3: Get Profile
Write-Host "[3] Testing GET /profile..." -ForegroundColor Yellow
$headers = @{
    "Authorization" = "Bearer $token"
}

try {
    $profileResponse = Invoke-RestMethod -Uri "$baseUrl/profile" -Method Get -Headers $headers
    Write-Host "✅ Get Profile Success!" -ForegroundColor Green
    Write-Host "   Name: $($profileResponse.data.name)" -ForegroundColor Gray
    Write-Host "   Email: $($profileResponse.data.email)" -ForegroundColor Gray
    Write-Host "   Photo URL: $($profileResponse.data.photo_url)" -ForegroundColor Gray
} catch {
    Write-Host "❌ Get Profile Failed: $_" -ForegroundColor Red
    exit 1
}

Write-Host ""

# Test 4: Update Profile
Write-Host "[4] Testing PUT /profile..." -ForegroundColor Yellow
$updateBody = @{
    name = "Updated Name $timestamp"
    phone = "08199999999"
    address = "Updated Address"
} | ConvertTo-Json

try {
    $updateResponse = Invoke-RestMethod -Uri "$baseUrl/profile" -Method Put -Body $updateBody -ContentType "application/json" -Headers $headers
    Write-Host "✅ Update Profile Success!" -ForegroundColor Green
    Write-Host "   New Name: $($updateResponse.data.user.name)" -ForegroundColor Gray
    Write-Host "   New Phone: $($updateResponse.data.user.phone)" -ForegroundColor Gray
    Write-Host "   Photo URL: $($updateResponse.data.user.photo_url)" -ForegroundColor Gray
} catch {
    Write-Host "❌ Update Profile Failed: $_" -ForegroundColor Red
}

Write-Host ""

# Test 5: Change Password
Write-Host "[5] Testing PUT /profile/password..." -ForegroundColor Yellow
$passwordBody = @{
    old_password = "password123"
    new_password = "newpassword456"
    new_password_confirmation = "newpassword456"
} | ConvertTo-Json

try {
    $passwordResponse = Invoke-RestMethod -Uri "$baseUrl/profile/password" -Method Put -Body $passwordBody -ContentType "application/json" -Headers $headers
    Write-Host "✅ Change Password Success!" -ForegroundColor Green
    Write-Host "   Message: $($passwordResponse.message)" -ForegroundColor Gray
} catch {
    Write-Host "❌ Change Password Failed: $_" -ForegroundColor Red
}

Write-Host ""

# Test 6: Logout
Write-Host "[6] Testing POST /logout..." -ForegroundColor Yellow
try {
    $logoutResponse = Invoke-RestMethod -Uri "$baseUrl/logout" -Method Post -Headers $headers
    Write-Host "✅ Logout Success!" -ForegroundColor Green
    Write-Host "   Message: $($logoutResponse.message)" -ForegroundColor Gray
} catch {
    Write-Host "❌ Logout Failed: $_" -ForegroundColor Red
}

Write-Host ""
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "  All Tests Completed!" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
