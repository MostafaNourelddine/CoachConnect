#!/bin/bash

# Laravel AWS Deployment Script
# This script automates the deployment process

echo "🚀 Starting Laravel deployment to AWS..."

# Update system packages
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y nginx mysql-client php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-bcmath php8.1-gd php8.1-intl php8.1-soap php8.1-xsl php8.1-readline php8.1-common php8.1-cli php8.1-json php8.1-opcache php8.1-common php8.1-mysql php8.1-zip php8.1-gd php8.1-mbstring php8.1-curl php8.1-xml php8.1-bcmath

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js and NPM
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Create application directory
sudo mkdir -p /var/www/coachconnect
sudo chown -R www-data:www-data /var/www/coachconnect

# Clone repository (replace with your actual repository URL)
# git clone https://github.com/yourusername/coachconnect.git /var/www/coachconnect

# Install PHP dependencies
cd /var/www/coachconnect
composer install --no-dev --optimize-autoloader

# Install Node dependencies and build assets
npm install
npm run build

# Set proper permissions
sudo chown -R www-data:www-data /var/www/coachconnect
sudo chmod -R 755 /var/www/coachconnect
sudo chmod -R 775 /var/www/coachconnect/storage
sudo chmod -R 775 /var/www/coachconnect/bootstrap/cache

# Configure Nginx
sudo cp /var/www/coachconnect/nginx.conf /etc/nginx/sites-available/coachconnect
sudo ln -s /etc/nginx/sites-available/coachconnect /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default

# Test Nginx configuration
sudo nginx -t

# Restart services
sudo systemctl restart nginx
sudo systemctl restart php8.1-fpm

echo "✅ Deployment completed successfully!"
echo "🌐 Your application should now be accessible at your domain/IP"
