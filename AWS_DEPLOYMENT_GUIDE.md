# 🚀 Complete AWS Deployment Guide for CoachConnect

## Prerequisites

-   AWS Account with billing enabled
-   AWS CLI installed and configured
-   Git repository for your code
-   Domain name (optional but recommended)

## Step 1: Prepare Your Laravel Application

### 1.1 Create Production Environment File

Create a `.env.production` file with the following content:

```env
APP_NAME="CoachConnect"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY_HERE
APP_DEBUG=false
APP_URL=https://your-domain.com

LOG_CHANNEL=stack
LOG_DEPRECATIONS_CHANNEL=null
LOG_LEVEL=error

# Database Configuration (AWS RDS)
DB_CONNECTION=mysql
DB_HOST=your-rds-endpoint.region.rds.amazonaws.com
DB_PORT=3306
DB_DATABASE=coachconnect
DB_USERNAME=your_db_username
DB_PASSWORD=your_db_password

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

MEMCACHED_HOST=127.0.0.1

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@your-domain.com"
MAIL_FROM_NAME="${APP_NAME}"

AWS_ACCESS_KEY_ID=your_aws_access_key
AWS_SECRET_ACCESS_KEY=your_aws_secret_key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-s3-bucket-name
```

## Step 2: Set Up AWS RDS Database

### 2.1 Create RDS MySQL Instance

1. Go to AWS RDS Console
2. Click "Create database"
3. Choose "MySQL"
4. Select "Free tier" (for testing) or "Production" template
5. Configure:
    - DB instance identifier: `coachconnect-db`
    - Master username: `admin`
    - Master password: `YourSecurePassword123!`
    - DB name: `coachconnect`
6. Choose instance class: `db.t3.micro` (free tier)
7. Storage: 20 GB (free tier)
8. Enable "Public access" for initial setup
9. Create database

### 2.2 Configure Security Group

1. Go to EC2 Console → Security Groups
2. Find the RDS security group
3. Add inbound rule:
    - Type: MySQL/Aurora
    - Port: 3306
    - Source: Your EC2 security group or 0.0.0.0/0 (for testing)

## Step 3: Set Up AWS EC2 Instance

### 3.1 Launch EC2 Instance

1. Go to EC2 Console
2. Click "Launch instance"
3. Choose "Ubuntu Server 22.04 LTS"
4. Instance type: `t2.micro` (free tier)
5. Create new key pair or use existing
6. Configure security group:
    - SSH (22) from your IP
    - HTTP (80) from anywhere
    - HTTPS (443) from anywhere
7. Launch instance

### 3.2 Connect to EC2 Instance

```bash
ssh -i your-key.pem ubuntu@your-ec2-public-ip
```

## Step 4: Install Required Software

### 4.1 Update System

```bash
sudo apt update && sudo apt upgrade -y
```

### 4.2 Install PHP 8.1 and Extensions

```bash
sudo apt install -y software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install -y php8.1-fpm php8.1-mysql php8.1-xml php8.1-mbstring php8.1-curl php8.1-zip php8.1-bcmath php8.1-gd php8.1-intl php8.1-soap php8.1-xsl php8.1-readline php8.1-common php8.1-cli php8.1-json php8.1-opcache
```

### 4.3 Install Composer

```bash
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### 4.4 Install Node.js and NPM

```bash
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

### 4.5 Install Nginx

```bash
sudo apt install -y nginx
```

## Step 5: Deploy Your Application

### 5.1 Clone Your Repository

```bash
sudo mkdir -p /var/www/coachconnect
sudo chown -R ubuntu:ubuntu /var/www/coachconnect
cd /var/www/coachconnect
git clone https://github.com/yourusername/coachconnect.git .
```

### 5.2 Install Dependencies

```bash
composer install --no-dev --optimize-autoloader
npm install
npm run build
```

### 5.3 Configure Environment

```bash
cp .env.production .env
php artisan key:generate
```

### 5.4 Set Permissions

```bash
sudo chown -R www-data:www-data /var/www/coachconnect
sudo chmod -R 755 /var/www/coachconnect
sudo chmod -R 775 /var/www/coachconnect/storage
sudo chmod -R 775 /var/www/coachconnect/bootstrap/cache
```

## Step 6: Configure Nginx

### 6.1 Create Nginx Configuration

```bash
sudo nano /etc/nginx/sites-available/coachconnect
```

Add this configuration:

```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/coachconnect/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### 6.2 Enable Site

```bash
sudo ln -s /etc/nginx/sites-available/coachconnect /etc/nginx/sites-enabled/
sudo rm /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl restart nginx
```

## Step 7: Run Database Migrations

### 7.1 Connect to RDS and Run Migrations

```bash
php artisan migrate --force
```

### 7.2 Create Admin User (Optional)

```bash
php artisan tinker
```

Then in tinker:

```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'mostafanoureddine@gmail.com',
    'password' => bcrypt('your_admin_password'),
    'role' => 'admin'
]);
```

## Step 8: Configure SSL with Let's Encrypt (Optional)

### 8.1 Install Certbot

```bash
sudo apt install -y certbot python3-certbot-nginx
```

### 8.2 Get SSL Certificate

```bash
sudo certbot --nginx -d your-domain.com -d www.your-domain.com
```

## Step 9: Set Up Domain (Optional)

### 9.1 Configure DNS

1. Go to your domain registrar
2. Add A record pointing to your EC2 public IP
3. Add CNAME record for www pointing to your domain

### 9.2 Update Application URL

Update your `.env` file with the correct domain:

```env
APP_URL=https://your-domain.com
```

## Step 10: Final Configuration

### 10.1 Optimize Laravel

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### 10.2 Set Up Log Rotation

```bash
sudo nano /etc/logrotate.d/laravel
```

Add:

```
/var/www/coachconnect/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    notifempty
    create 644 www-data www-data
}
```

## Step 11: Monitoring and Maintenance

### 11.1 Set Up CloudWatch (Optional)

1. Go to CloudWatch Console
2. Create custom metrics for your application
3. Set up alarms for CPU, memory, and disk usage

### 11.2 Set Up Automated Backups

```bash
# Create backup script
sudo nano /usr/local/bin/backup-coachconnect.sh
```

Add:

```bash
#!/bin/bash
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -h your-rds-endpoint -u your_username -p your_password coachconnect > /var/backups/coachconnect_$DATE.sql
find /var/backups -name "coachconnect_*.sql" -mtime +7 -delete
```

## Security Checklist

-   [ ] Change default SSH port
-   [ ] Set up fail2ban
-   [ ] Configure firewall (UFW)
-   [ ] Use strong passwords
-   [ ] Enable automatic security updates
-   [ ] Set up monitoring and alerting

## Cost Optimization

-   Use t2.micro for development
-   Use RDS free tier for testing
-   Set up CloudWatch billing alerts
-   Use S3 for file storage
-   Consider using CloudFront for CDN

## Troubleshooting

### Common Issues:

1. **Permission errors**: Check file ownership and permissions
2. **Database connection**: Verify RDS security groups and credentials
3. **Nginx errors**: Check configuration syntax
4. **PHP errors**: Check error logs in `/var/log/nginx/error.log`

### Useful Commands:

```bash
# Check Nginx status
sudo systemctl status nginx

# Check PHP-FPM status
sudo systemctl status php8.1-fpm

# View Laravel logs
tail -f /var/www/coachconnect/storage/logs/laravel.log

# Test database connection
php artisan tinker
DB::connection()->getPdo();
```

## Next Steps

1. Set up automated deployments with GitHub Actions
2. Configure monitoring with New Relic or DataDog
3. Set up staging environment
4. Implement CI/CD pipeline
5. Set up automated backups

Your CoachConnect application should now be live on AWS! 🎉
