-- Update kolom foto menjadi photo di tabel users
-- Jalankan SQL ini di MySQL sebelum testing aplikasi

USE login2310001;

-- Rename kolom foto menjadi photo
ALTER TABLE users CHANGE COLUMN foto photo VARCHAR(255) NULL;
