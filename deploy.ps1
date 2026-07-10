# Pastikan Anda menjalankan ini di dalam folder proyek Anda (d:\vscode\UI_UX)
# 1. Upload file zip ke server Anda
scp -i "C:\Users\raiha\.ssh\id_rsa" deploy.zip overlord@overlord.my.id:/home2/overlord/public_html/

# 2. Login ke Server
ssh -i "C:\Users\raiha\.ssh\id_rsa" overlord@overlord.my.id

# ==========================================
# JALANKAN PERINTAH BERIKUT DI DALAM SERVER:
# ==========================================

cd /home2/overlord/public_html

# Ekstrak file (timpa jika ada)
unzip -o deploy.zip

# Konfigurasi database di file .env
cp .env.example .env
sed -i 's/DB_DATABASE=.*/DB_DATABASE=overlord_lapstore/' .env
sed -i 's/DB_USERNAME=.*/DB_USERNAME=overlord_lapstore/' .env
sed -i 's/DB_PASSWORD=.*/DB_PASSWORD="171005Rzk!08!"/' .env

# Install dependensi PHP
composer install --no-dev --optimize-autoloader

# Setup Application Key & Link Storage
php artisan key:generate
php artisan storage:link

# Jalankan Migrasi & Pengisian Data Produk
php artisan migrate:fresh --seed
