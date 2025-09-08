# Deployment Guide

## GitHub Setup

### 1. Create GitHub Repository

1. Go to [GitHub](https://github.com) and create a new repository
2. Name it `taskflow-backend`
3. Don't initialize with README (we already have one)
4. Copy the repository URL

### 2. Push to GitHub

```bash
# Add GitHub remote (replace with your repository URL)
git remote add origin https://github.com/YOUR_USERNAME/taskflow-backend.git

# Push to GitHub
git branch -M main
git push -u origin main
```

## Environment Setup for Production

### 1. Environment Variables

Create `.env` file with production values:

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database (use MySQL/PostgreSQL for production)
DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=taskflow_production
DB_USERNAME=your-db-user
DB_PASSWORD=your-secure-password

# Google Drive API
GOOGLE_CLIENT_ID=your_production_client_id
GOOGLE_CLIENT_SECRET=your_production_client_secret
GOOGLE_REDIRECT_URI=https://your-domain.com/api/auth/google/callback

# Gemini AI
GEMINI_API_KEY=your_production_gemini_key
```

### 2. Production Deployment Steps

```bash
# Install dependencies
composer install --optimize-autoloader --no-dev

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate --force

# Create storage link
php artisan storage:link

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set proper permissions
chmod -R 755 storage bootstrap/cache
```

## Security Checklist

- [ ] Update all default passwords
- [ ] Enable HTTPS
- [ ] Set proper file permissions
- [ ] Configure firewall rules
- [ ] Enable rate limiting
- [ ] Set up monitoring and logging
- [ ] Regular security updates
- [ ] Backup strategy in place

## Monitoring

### Health Check Endpoint

Add to `routes/web.php`:
```php
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now(),
        'services' => [
            'database' => DB::connection()->getPdo() ? 'connected' : 'disconnected',
            'storage' => Storage::disk('local')->exists('.gitignore') ? 'accessible' : 'inaccessible'
        ]
    ]);
});
```

### Log Monitoring

Monitor these log files:
- `storage/logs/laravel.log` - Application logs
- Web server access/error logs
- Database slow query logs