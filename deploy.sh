#!/bin/bash

# Dream Drive Platform - Automated Deployment Script
# Targeted OS: Ubuntu/Debian

set -e

echo "🚀 Starting Deployment of Dream Drive Platform..."

# 1. Update and Install Prerequisites
echo "📦 Installing System Dependencies (PHP 8.4, Nginx, PostgreSQL)..."
sudo apt update
sudo apt install -y software-properties-common curl git unzip
sudo add-apt-repository -y ppa:ondrej/php
sudo apt update

sudo apt install -y php8.4 php8.4-fpm php8.4-pgsql php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-intl
sudo apt install -y nginx postgresql postgresql-contrib

# 2. Install Composer
echo "🎼 Installing Composer..."
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# 3. Install Node.js (v20)
echo "🟢 Installing Node.js..."
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs

# 4. Database Setup
echo "🐘 Configuring PostgreSQL..."
sudo -u postgres psql -c "CREATE DATABASE dream_drive;" || true
sudo -u postgres psql -c "CREATE USER dream_user WITH PASSWORD 'dream_password';" || true
sudo -u postgres psql -c "GRANT ALL PRIVILEGES ON DATABASE dream_drive TO dream_user;" || true

# 5. Prepare Web Directory
echo "📂 Preparing Web Directory..."
sudo mkdir -p /var/www/dream-drive
sudo chown -R $USER:$USER /var/www/dream-drive

# [NOTE] You should copy your project files to /var/www/dream-drive now if not already there.
# If this is a fresh clone:
# git clone <your-repo> /var/www/dream-drive

# 6. Configure Environment
echo "⚙️ Configuring Laravel Environment..."
cd /var/www/dream-drive
if [ ! -f .env ]; then
    cp .env.example .env
    # Update .env values (Database, App URL, etc.)
    sed -i 's/DB_CONNECTION=sqlite/DB_CONNECTION=pgsql/' .env
    sed -i 's/DB_HOST=127.0.0.1/DB_HOST=127.0.0.1/' .env
    sed -i 's/DB_DATABASE=laravel/DB_DATABASE=dream_drive/' .env
    sed -i 's/DB_USERNAME=root/DB_USERNAME=dream_user/' .env
    sed -i 's/DB_PASSWORD=/DB_PASSWORD=dream_password/' .env
fi

# 7. Install Dependencies & Build
echo "🚚 Installing PHP and JS Dependencies..."
composer install --optimize-autoloader --no-dev
npm install
npm run build

# 8. Setup Laravel
echo "✨ Finalizing Laravel Setup..."
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link

# 9. Set Permissions
echo "🔐 Setting Permissions..."
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

# 10. Nginx Configuration
echo "🌐 Configuring Nginx..."
cat <<EOF | sudo tee /etc/nginx/sites-available/dream-drive
server {
    listen 80;
    server_name localhost;
    root /var/www/dream-drive/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files \$uri \$uri/ /index.php?\$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 444 = /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
        fastcgi_param SCRIPT_FILENAME \$realpath_root\$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
EOF

sudo ln -sf /etc/nginx/sites-available/dream-drive /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx

echo "✅ Dream Drive is ready on localhost!"

# 11. Cloudflare Tunnel
# echo "☁️ Installing Cloudflared..."
# if ! command -v cloudflared &> /dev/null; then
#     curl -L --output cloudflared.deb https://github.com/cloudflare/cloudflared/releases/latest/download/cloudflared-linux-amd64.deb
#     sudo dpkg -i cloudflared.deb
# fi

# if [ ! -z "$1" ]; then
#     echo "🔑 Setting up Cloudflare Tunnel with provided token..."
#     sudo cloudflared service install "$1"
#     sudo systemctl start cloudflared
#     echo "✅ Cloudflare Tunnel service installed and started!"
# else
#     echo "💡 No tunnel token provided. You can set it up manually later by running:"
#     echo "   sudo cloudflared service install <YOUR_TOKEN>"
# fi

# echo "🎉 Deployment Script Finished!"
