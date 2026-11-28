# Testing Checklist - Modul 12

## Tanggal: 21 November 2026
## IP Development: 192.168.18.169:8000

---

## ✅ Backend Testing (Laravel)

### Authentication Endpoints
- [ ] POST `/api/register` - Create new account
  - Response memiliki field `photo_url`
- [ ] POST `/api/login` - Login with credentials
  - Response memiliki field `photo_url`
- [ ] GET `/api/profile` - Get user profile
  - Response memiliki field `photo_url`

### Profile Management Endpoints
- [ ] PUT `/api/profile` - Update profile (name, email, phone, address)
  - Response memiliki field `photo_url`
- [ ] PUT `/api/profile/password` - Change password
  - Old password validation works
  - New password updated successfully
- [ ] POST `/api/profile/photo` - Upload profile photo
  - Image converted to WebP (512x512, center crop)
  - Stored in `storage/app/public/profiles/`
  - Response memiliki field `photo_url` dengan full URL
  - URL dapat diakses via browser

### Storage & File System
- [ ] Symlink `public/storage` -> `storage/app/public` exists
- [ ] File `.env` memiliki `FILESYSTEM_DISK=public`
- [ ] Upload file tersimpan di `storage/app/public/profiles/`
- [ ] File dapat diakses via `http://192.168.18.169:8000/storage/profiles/xxx.webp`

### Database
- [ ] Database `login2310001` connected
- [ ] Table `users` memiliki kolom `photo` (VARCHAR 255 NULL)
- [ ] Photo path tersimpan sebagai relative path: `profiles/xxx.webp`

---

## 📱 Mobile Testing (React Native Expo)

### Configuration
- [ ] File `src/config/api.ts` menggunakan IP `192.168.18.169:8000`
- [ ] `IS_PRODUCTION = false` untuk testing lokal
- [ ] Expo Go installed di Android phone
- [ ] Phone dan laptop di network WiFi yang sama

### App Screens
- [ ] **Login Screen** - Login berhasil, redirect ke `/(tabs)/home`
- [ ] **Register Screen** - Register berhasil, redirect ke `/(tabs)/home`
- [ ] **Home Screen (Beranda)** - Tampil marketplace UI
- [ ] **Profil Screen** - Tampil form update profile

### Profile Features (Modul 12)
- [ ] **Display Current Profile**
  - Nama, email, phone, address tampil
  - Foto profil tampil (jika sudah upload)
  - Avatar default tampil (jika belum upload foto)

- [ ] **Upload Photo**
  - Button "Pilih Foto" berfungsi
  - Permission camera/gallery granted
  - Image picker terbuka
  - Pilih foto dari gallery berhasil
  - Preview foto tampil di screen
  - Loading indicator muncul saat upload
  - Sukses: Alert "Foto profil berhasil diperbarui"
  - Foto baru langsung tampil tanpa reload

- [ ] **Update Profile**
  - Form dapat diisi/diedit
  - Validation bekerja (required fields)
  - Loading indicator muncul saat update
  - Sukses: Alert "Profil berhasil diperbarui"
  - Data terupdate langsung tanpa reload

- [ ] **Change Password**
  - Modal "Ubah Password" terbuka
  - Form password lama, baru, konfirmasi
  - Validation password lama bekerja
  - Validation password match bekerja
  - Loading indicator muncul saat update
  - Sukses: Alert "Password berhasil diubah"
  - Modal tertutup otomatis

### Error Handling
- [ ] Network error ditangani dengan baik
- [ ] Validation error ditampilkan dengan jelas
- [ ] Token expired/invalid redirect ke login

---

## 🧪 Manual Testing Steps

### 1. Test Registration & Login
```bash
# Di Expo Go Mobile App:
1. Buka app di Expo Go
2. Tap "Belum punya akun? Daftar di sini"
3. Isi form registrasi lengkap
4. Tap "Daftar"
5. Verifikasi redirect ke Beranda (Marketplace)
6. Logout
7. Login lagi dengan credentials yang sama
8. Verifikasi redirect ke Beranda
```

### 2. Test Profile Photo Upload
```bash
# Di Expo Go Mobile App - Tab Profil:
1. Tap tab "Profil" di bottom navigation
2. Verifikasi data profil tampil
3. Tap button "Pilih Foto"
4. Grant permission jika diminta
5. Pilih foto dari gallery
6. Tunggu loading
7. Verifikasi foto baru tampil
8. Buka browser di laptop: http://192.168.18.169:8000/storage/profiles/
9. Verifikasi file .webp ada dan bisa dibuka
```

### 3. Test Update Profile
```bash
# Di Expo Go Mobile App - Tab Profil:
1. Edit field Name (ubah nama)
2. Edit field Phone (ubah nomor)
3. Edit field Address (ubah alamat)
4. Tap "Simpan Perubahan"
5. Tunggu loading
6. Verifikasi alert sukses
7. Verifikasi data baru tampil di form
8. Reload app (pull to refresh)
9. Verifikasi data masih terupdate
```

### 4. Test Change Password
```bash
# Di Expo Go Mobile App - Tab Profil:
1. Tap button "Ubah Password"
2. Modal terbuka
3. Isi Password Lama (yang salah) -> tap Simpan
4. Verifikasi error "Password lama salah"
5. Isi Password Lama (yang benar)
6. Isi Password Baru: "newpass123"
7. Isi Konfirmasi Password: "different" -> tap Simpan
8. Verifikasi error "Password tidak cocok"
9. Isi Konfirmasi Password: "newpass123" -> tap Simpan
10. Verifikasi alert "Password berhasil diubah"
11. Modal tertutup
12. Logout dan login dengan password baru
13. Verifikasi login berhasil
```

---

## 🚀 Pre-Deployment Checklist

### Backend (Laravel) - Before Railway Deploy
- [ ] GitHub repository updated with latest code
- [ ] File `Procfile` exists with correct release command
- [ ] File `railway.json` exists with correct build config
- [ ] File `.env.example` updated with all required variables
- [ ] File `composer.json` memiliki PHP version constraint: `"php": "^8.2"`
- [ ] All routes tested locally and working
- [ ] Database migrations ready: `0001_01_01_000000_create_users_table.php`
- [ ] Storage symlink command in Procfile: `php artisan storage:link`

### Mobile (React Native Expo) - Before EAS Build
- [ ] File `eas.json` exists with preview profile
- [ ] File `app.json` memiliki correct package name
- [ ] Camera/Gallery permissions configured in app.json
- [ ] All dependencies installed: `expo-image-picker`, `expo-file-system`
- [ ] Splash screen dan icon configured
- [ ] `IS_PRODUCTION = false` untuk testing lokal (akan diubah saat deploy)

---

## 📝 Notes

### Known Issues
- None (semua sudah fixed!)

### Environment Variables untuk Railway
```env
APP_NAME=DenilAppApi
APP_ENV=production
APP_KEY=base64:xxx  # akan di-generate otomatis
APP_DEBUG=false
APP_URL=https://denilappapi-production.up.railway.app

DB_CONNECTION=mysql
DB_HOST=containers-us-west-xxx.railway.app
DB_PORT=3306
DB_DATABASE=railway
DB_USERNAME=root
DB_PASSWORD=xxx

FILESYSTEM_DISK=public
SESSION_DRIVER=file
QUEUE_CONNECTION=database
```

### Testing URLs
- **Local Backend:** http://192.168.18.169:8000/api
- **Local Storage:** http://192.168.18.169:8000/storage/profiles/
- **Production Backend:** https://denilappapi-production.up.railway.app/api (after deploy)

---

## ✅ Sign-Off

Tested by: _________________  
Date: _________________  
Result: [ ] PASS  [ ] FAIL  
Notes: _________________

