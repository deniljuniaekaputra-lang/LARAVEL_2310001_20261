# 🚀 Panduan Deployment Lengkap - Modul 12

**Tanggal:** 21 November 2026  
**Project:** DenilAppApi (Laravel Backend) + tugas1mobile2 (React Native Expo)  
**Status:** ✅ Ready for Deployment

---

## 📋 Summary

### ✅ Yang Sudah Selesai

#### Backend (Laravel 13)
- ✅ Authentication system dengan custom token (base64)
- ✅ Profile management (update name, email, phone, address)
- ✅ Change password feature
- ✅ Photo upload dengan WebP conversion (512x512px, center crop)
- ✅ Storage symlink configured
- ✅ Database MySQL ready
- ✅ API responses konsisten dengan struktur `data` wrapper
- ✅ Photo URL generation dengan full URL atau null fallback

#### Mobile (React Native Expo)
- ✅ Login & Register screens
- ✅ Home (Beranda) screen dengan marketplace UI
- ✅ Profile screen dengan upload photo, update profile, change password
- ✅ Routing structure `(tabs)` working correctly
- ✅ Camera/Gallery permissions configured
- ✅ Image picker & file system integrated
- ✅ API service layer complete

#### Files Ready for Deployment
- ✅ `Procfile` - Railway deployment config
- ✅ `railway.json` - Build configuration
- ✅ `eas.json` - EAS Build configuration
- ✅ `.env.example` - Environment variables template

---

## 🎯 Next Steps: Deployment

### Part 1: Deploy Backend ke Railway.app (Free Hosting)

#### 1.1. Push ke GitHub
```bash
cd D:\deniljep2310001APP\DenilAppApi

# Check status
git status

# Add all changes
git add .

# Commit
git commit -m "Ready for Railway deployment - Modul 12 complete"

# Push to GitHub
git push origin main
```

#### 1.2. Create Railway Project
1. Buka https://railway.app/
2. Login dengan GitHub
3. Klik **"New Project"**
4. Pilih **"Deploy from GitHub repo"**
5. Select repository: **LARAVEL_2310001_20261**
6. Klik **"Deploy Now"**

#### 1.3. Add MySQL Database
1. Di Railway dashboard, klik **"New"** → **"Database"** → **"Add MySQL"**
2. Wait for database to be created
3. Railway akan otomatis inject environment variables:
   - `MYSQL_HOST`
   - `MYSQL_PORT`
   - `MYSQL_USER`
   - `MYSQL_PASSWORD`
   - `MYSQL_DATABASE`

#### 1.4. Configure Environment Variables
Di Railway dashboard → Settings → Variables, tambahkan:

```env
APP_NAME=DenilAppApi
APP_ENV=production
APP_DEBUG=false
APP_URL=https://denilappapi-production.up.railway.app

# Database (Auto-injected by Railway MySQL)
DB_CONNECTION=mysql
# DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD sudah di-inject

FILESYSTEM_DISK=public
SESSION_DRIVER=file
QUEUE_CONNECTION=database
CACHE_STORE=file

LOG_CHANNEL=stack
LOG_LEVEL=info
```

**IMPORTANT:** Railway akan auto-generate `APP_KEY` saat first deployment.

#### 1.5. Get Production URL
Setelah deployment selesai:
1. Di Railway dashboard, copy **Domain** URL (contoh: `denilappapi-production.up.railway.app`)
2. Update environment variable `APP_URL` dengan URL tersebut
3. Redeploy jika perlu

#### 1.6. Test Production API
```bash
# Test register
curl -X POST https://denilappapi-production.up.railway.app/api/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test User",
    "email": "test@example.com",
    "no_hp": "08123456789",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Expected response:
# {
#   "success": true,
#   "message": "Registrasi akun berhasil.",
#   "data": {
#     "token": "...",
#     "user": { ... }
#   }
# }
```

---

### Part 2: Deploy Mobile ke EAS Build (APK for Android)

#### 2.1. Update Production URL
Edit file `D:\deniljep2310001APP\tugas1mobile2\src\config\api.ts`:

```typescript
const IS_PRODUCTION = true; // ⚠️ UBAH JADI true!

export const API_BASE_URL = IS_PRODUCTION 
  ? "https://denilappapi-production.up.railway.app/api"  // ⚠️ GANTI dengan URL Railway!
  : "http://192.168.18.169:8000/api";
```

#### 2.2. Install EAS CLI (Jika belum)
```bash
npm install -g eas-cli
```

#### 2.3. Login ke Expo
```bash
cd D:\deniljep2310001APP\tugas1mobile2
eas login
```

#### 2.4. Configure EAS (Jika belum)
```bash
eas build:configure
```

Ini akan create/update `eas.json` (sudah ada).

#### 2.5. Build APK for Android
```bash
# Build APK (preview profile = APK langsung bisa diinstall)
eas build --platform android --profile preview

# EAS akan:
# 1. Upload source code
# 2. Build di cloud
# 3. Generate APK
# 4. Provide download link
```

**Estimasi waktu:** 10-20 menit tergantung queue.

#### 2.6. Download APK
Setelah build selesai:
1. EAS akan show **download link** di terminal
2. Copy link tersebut
3. Download APK file (contoh: `build-xxx.apk`)
4. Transfer ke Android phone via:
   - Google Drive
   - WhatsApp
   - USB Transfer
   - Email

#### 2.7. Install APK di Android Phone
1. Buka file APK di phone
2. Android mungkin warning "Install from unknown source"
3. Allow installation
4. App akan terinstall dengan nama sesuai `app.json` → `name`

---

## 🧪 Testing Production App

### Test Flow Lengkap:
1. **Install APK** di Android phone
2. **Open app** (tidak perlu Expo Go lagi!)
3. **Register** akun baru
   - Nama: (isi nama Anda)
   - Email: (email unik)
   - No HP: 08xxx
   - Password: min 6 karakter
4. **Verifikasi** redirect ke Beranda (Marketplace)
5. **Logout** dan **Login** lagi
6. **Tap tab Profil**
7. **Upload foto:**
   - Tap "Pilih Foto"
   - Grant permission
   - Pilih foto dari gallery
   - Tunggu upload
   - Verifikasi foto tampil
8. **Update profile:**
   - Edit nama, phone, atau address
   - Tap "Simpan Perubahan"
   - Verifikasi alert sukses
9. **Change password:**
   - Tap "Ubah Password"
   - Isi form password
   - Tap Simpan
   - Logout dan login dengan password baru

---

## 📦 Files for Submission

### Yang Harus Dikumpulkan ke Dosen:

1. **Backend Production URL**
   ```
   https://denilappapi-production.up.railway.app
   ```

2. **GitHub Repository**
   ```
   Backend: https://github.com/deniljuniaekaputra-lang/LARAVEL_2310001_20261
   Mobile: (push jika ada repo)
   ```

3. **APK Download Link**
   ```
   Link dari EAS Build atau upload ke Google Drive
   ```

4. **Screenshots** (Ambil dari phone):
   - Login screen
   - Register screen
   - Beranda (Home) screen
   - Profil screen (sebelum upload foto)
   - Profil screen (setelah upload foto)
   - Update profile success alert
   - Change password modal
   - Change password success alert

5. **Testing Evidence** (Video):
   - Record video testing di phone:
     - Register → Login → Upload Photo → Update Profile → Change Password
     - Duration: 2-3 menit

6. **Documentation** (PDF):
   - Panduan instalasi APK
   - Panduan menggunakan fitur-fitur app
   - API endpoints documentation
   - Database schema

---

## 📝 API Endpoints Documentation

### Base URL (Production)
```
https://denilappapi-production.up.railway.app/api
```

### Endpoints

#### 1. Register
```http
POST /register
Content-Type: application/json

Request Body:
{
  "name": "John Doe",
  "email": "john@example.com",
  "no_hp": "08123456789",
  "password": "password123",
  "password_confirmation": "password123"
}

Response (201):
{
  "success": true,
  "message": "Registrasi akun berhasil.",
  "data": {
    "token": "base64_encoded_token",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "no_hp": "08123456789",
      "photo": null,
      "photo_url": null,
      "created_at": "2026-11-21T...",
      "updated_at": "2026-11-21T..."
    }
  }
}
```

#### 2. Login
```http
POST /login
Content-Type: application/json

Request Body:
{
  "email": "john@example.com",
  "password": "password123"
}

Response (200):
{
  "success": true,
  "message": "Login berhasil.",
  "data": {
    "token": "base64_encoded_token",
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "no_hp": "08123456789",
      "photo": "profiles/xxx.webp",
      "photo_url": "https://...railway.app/storage/profiles/xxx.webp",
      "created_at": "2026-11-21T...",
      "updated_at": "2026-11-21T..."
    }
  }
}
```

#### 3. Get Profile
```http
GET /profile
Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "data": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com",
    "no_hp": "08123456789",
    "photo": "profiles/xxx.webp",
    "photo_url": "https://...railway.app/storage/profiles/xxx.webp",
    "created_at": "2026-11-21T...",
    "updated_at": "2026-11-21T..."
  }
}
```

#### 4. Update Profile
```http
PUT /profile
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
  "name": "John Doe Updated",
  "email": "john@example.com",
  "no_hp": "08199999999"
}

Response (200):
{
  "success": true,
  "message": "Profil berhasil diperbarui.",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe Updated",
      "email": "john@example.com",
      "no_hp": "08199999999",
      "photo": "profiles/xxx.webp",
      "photo_url": "https://...railway.app/storage/profiles/xxx.webp",
      ...
    }
  }
}
```

#### 5. Change Password
```http
PUT /profile/password
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
  "old_password": "password123",
  "new_password": "newpassword456",
  "new_password_confirmation": "newpassword456"
}

Response (200):
{
  "success": true,
  "message": "Kata sandi berhasil diubah."
}
```

#### 6. Upload Photo
```http
POST /profile/photo
Authorization: Bearer {token}
Content-Type: multipart/form-data

Form Data:
photo: (binary file - jpg/png/webp)

Response (200):
{
  "success": true,
  "message": "Foto profil berhasil diperbarui.",
  "data": {
    "user": {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "photo": "profiles/6b0a90e0abcdef.webp",
      "photo_url": "https://...railway.app/storage/profiles/6b0a90e0abcdef.webp",
      ...
    }
  }
}
```

#### 7. Logout
```http
POST /logout
Authorization: Bearer {token}

Response (200):
{
  "success": true,
  "message": "Logout berhasil."
}
```

---

## 🔧 Troubleshooting

### Backend Issues

#### "APP_KEY is missing"
```bash
# Di Railway dashboard → Settings → Variables → Generate New Variable
# Atau run command setelah deploy:
php artisan key:generate --show
# Copy output dan paste ke Railway env variable APP_KEY
```

#### "Storage symlink not working"
Railway otomatis run `php artisan storage:link` via Procfile.  
Jika masih issue, check Procfile:
```
release: php artisan storage:link && php artisan migrate --force
```

#### "Database connection failed"
Check Railway MySQL variables sudah di-inject.  
Test connection di Railway logs.

### Mobile Issues

#### "Network request failed"
- Check `IS_PRODUCTION = true` di api.ts
- Check Railway URL sudah benar dan HTTPS
- Check phone memiliki internet connection

#### "Cannot read property 'token' of undefined"
Check response structure dari API. Pastikan response.data.token dan response.data.user ada.

#### "Image picker not working"
Check permissions di app.json:
```json
"plugins": [
  [
    "expo-image-picker",
    {
      "photosPermission": "Aplikasi membutuhkan akses ke galeri foto Anda.",
      "cameraPermission": "Aplikasi membutuhkan akses ke kamera Anda."
    }
  ]
]
```

---

## ✅ Final Checklist

### Before Submission
- [ ] Backend deployed to Railway and accessible
- [ ] Mobile APK built and tested on Android phone
- [ ] All features working in production
- [ ] Screenshots captured
- [ ] Video demo recorded
- [ ] Documentation prepared
- [ ] GitHub repositories updated
- [ ] Submission files organized

### Submission Package
```
📁 Modul12_Submission/
├── 📄 Backend_URL.txt
├── 📄 GitHub_Links.txt
├── 📄 APK_Download_Link.txt
├── 📁 Screenshots/
│   ├── 01_login.png
│   ├── 02_register.png
│   ├── 03_home.png
│   ├── 04_profile_before.png
│   ├── 05_profile_after.png
│   ├── 06_update_success.png
│   └── 07_change_password.png
├── 📁 Video/
│   └── demo.mp4
└── 📄 Documentation.pdf
```

---

## 🎓 Notes untuk Presentasi

### Points to Highlight:
1. **Authentication System:** Custom base64 token auth (tidak pakai Sanctum karena simplified)
2. **Image Processing:** WebP conversion dengan GD extension, 512x512px center crop
3. **Storage Management:** Symlink public storage, relative paths in database
4. **API Response Structure:** Konsisten dengan `data` wrapper dan `photo_url` field
5. **Mobile Features:** Image picker, form validation, loading states, error handling
6. **Deployment:** Free hosting Railway (backend) + EAS Build (mobile APK)

### Technical Stack:
- **Backend:** Laravel 13, PHP 8.2, MySQL, GD Extension
- **Mobile:** React Native, Expo SDK 52, TypeScript
- **Hosting:** Railway.app (backend), EAS Build (mobile)
- **Storage:** Public disk with symlink, WebP images

---

## 📞 Contact & Support

**Developer:** Denil Juniaekaputra  
**GitHub:** https://github.com/deniljuniaekaputra-lang  
**Date:** 21 November 2026  
**Version:** 1.0.0 - Production Ready

---

**Good luck with your submission! 🚀**
