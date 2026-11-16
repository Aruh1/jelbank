-- =========================================================
-- BAB 7 - CRUD I (opsional)
-- Membuat akun contoh Siti Aminah bisa login lewat halaman login.
-- Di BAB 6 kata sandi contoh masih berupa teks biasa. Sejak BAB 7 kata sandi
-- disimpan dalam bentuk hash (password_hash), jadi data contoh perlu diperbarui.
-- Cara pakai: pilih database db_jelbank di phpMyAdmin, buka tab SQL, lalu jalankan.
-- Setelah query ini dijalankan:
--   email      : siti.aminah@email.com
--   kata sandi : rahasia123
-- =========================================================

UPDATE tb_nasabah
SET password = '$2y$10$eConZwKQDLnW/GCvhwCZsuNM1SF8Griu0Xljt9uQ0QWcq2/iuT3D2'
WHERE email = 'siti.aminah@email.com';
