@echo off
chcp 65001 >nul
echo ==============================================
echo   EduMeet - Pemasangan Otomatis (Laragon)
echo ==============================================

if not exist artisan (
  echo [GAGAL] File artisan tidak ditemukan. Jalankan pasang.bat dari folder ROOT project Laravel.
  pause & exit /b 1
)

echo [1/6] Menghapus migration bawaan Laravel...
del /q database\migrations\0001_01_01_*.php 2>nul
if exist resources\views\welcome.blade.php del /q resources\views\welcome.blade.php

echo [2/6] Mengatur .env ...
powershell -NoProfile -ExecutionPolicy Bypass -File setup-env.ps1

echo [3/6] Mengatur zona waktu Asia/Jakarta ...
powershell -NoProfile -Command "(Get-Content config\app.php -Raw) -replace \"'timezone' => 'UTC'\", \"'timezone' => 'Asia/Jakarta'\" | Set-Content config\app.php -NoNewline"

echo [4/6] Membuat database edumeet_db ...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS edumeet_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if errorlevel 1 (
  echo [PERINGATAN] Perintah mysql tidak dikenali / gagal. Buat database "edumeet_db" manual lewat phpMyAdmin/HeidiSQL, lalu tekan tombol apa saja.
  pause
)

echo [5/6] Migrasi tabel + data contoh ...
call php artisan config:clear
call php artisan migrate:fresh --seed --force
if errorlevel 1 (
  echo [GAGAL] Migrasi error. Pastikan MySQL di Laragon sudah START dan database sudah ada.
  pause & exit /b 1
)

echo [6/6] Menghubungkan storage publik ...
call php artisan storage:link

echo.
echo ==============================================
echo   SELESAI!  Buka: http://edumeet.test  (atau jalankan: php artisan serve)
echo   Admin   : admin@edumeet.test   / Admin@EduMeet2026
echo   Peserta : peserta@edumeet.test / Peserta@2026
echo ==============================================
pause
