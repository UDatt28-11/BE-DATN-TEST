@echo off
echo ========================================
echo    SETUP DATABASE LARAVEL
echo ========================================
echo.

echo [1/4] Chạy migrations...
php artisan migrate:fresh

echo.
echo [2/4] Chạy seeders...
php artisan db:seed

echo.
echo [3/4] Tạo storage link...
php artisan storage:link

echo.
echo [4/4] Tạo thư mục uploads...
if not exist "public\uploads\songs" mkdir "public\uploads\songs"

echo.
echo ========================================
echo    HOÀN THÀNH SETUP DATABASE!
echo ========================================
echo.
echo Dữ liệu đã được tạo:
echo - 10 categories (Pop, Rock, Ballad, EDM, Rap, Hip Hop, Electronic, Jazz, R&B, Country)
echo - 15 bài hát mẫu (bao gồm cả tiếng Việt và tiếng Anh)
echo - 10 users mẫu
echo.
echo Bây giờ bạn có thể:
echo 1. Chạy backend: php artisan serve
echo 2. Chạy frontend: npm run dev (trong thư mục FE/fr)
echo 3. Truy cập: http://localhost:8000/api/songs
echo.
pause
