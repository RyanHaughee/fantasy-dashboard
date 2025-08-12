# Environment Setup Guide - Fantasy Football Dashboard

## Overview

This guide provides step-by-step instructions for setting up the development environment for the Fantasy Football Dashboard project. The project uses Laravel for the backend and Vue.js for the frontend.

## Prerequisites

Before starting, ensure you have the following installed:

- **PHP 8.2+** with required extensions
- **Composer** (PHP package manager)
- **Node.js 18+** and npm
- **Git**
- **Database system** (MySQL recommended, SQLite for development)

## Quick Start

### 1. Clone the Repository

```bash
git clone <repository-url>
cd fantasy-dashboard
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment configuration
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup

#### Option A: SQLite (Recommended for Development)

```bash
# Create SQLite database file
touch database/database.sqlite

# Update .env file
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

#### Option B: MySQL

```bash
# Start MySQL service
brew services start mysql

# Create database
mysql -u root -p
CREATE DATABASE fantasy_dashboard;
exit;

# Update .env file
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fantasy_dashboard
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Run Migrations

```bash
php artisan migrate
```

### 6. Start Development Servers

```bash
# Start Laravel backend (in one terminal)
php artisan serve

# Start Vue.js frontend (in another terminal)
npm run dev
```

## Environment Variables

### Required Variables

| Variable | Description | Default Value |
|----------|-------------|---------------|
| `APP_NAME` | Application name | "Fantasy Football Dashboard" |
| `APP_ENV` | Environment | local |
| `APP_KEY` | Encryption key | (auto-generated) |
| `APP_DEBUG` | Debug mode | true |
| `APP_URL` | Application URL | http://localhost:8000 |

### Database Configuration

| Variable | Description | Default Value |
|----------|-------------|---------------|
| `DB_CONNECTION` | Database driver | sqlite |
| `DB_HOST` | Database host | 127.0.0.1 |
| `DB_PORT` | Database port | 3306 |
| `DB_DATABASE` | Database name | fantasy_dashboard |
| `DB_USERNAME` | Database username | root |
| `DB_PASSWORD` | Database password | (empty) |

### Cache Configuration

| Variable | Description | Default Value |
|----------|-------------|---------------|
| `CACHE_STORE` | Cache driver | database |
| `CACHE_PREFIX` | Cache key prefix | fantasy_ |

### Sleeper API Configuration

| Variable | Description | Default Value |
|----------|-------------|---------------|
| `SLEEPER_API_BASE_URL` | API base URL | https://api.sleeper.app/v1 |
| `SLEEPER_API_RATE_LIMIT` | Rate limit (calls/min) | 1000 |
| `SLEEPER_API_CACHE_TTL` | Default cache TTL | 3600 |
| `SLEEPER_API_PLAYERS_CACHE_TTL` | Players cache TTL | 86400 |

## Verification Steps

### Database Connectivity

1. **Basic Connection Test**
   ```bash
   php artisan migrate:status
   ```
   Expected: Shows migration status without errors

2. **Database Information**
   ```bash
   php artisan db:show
   ```
   Expected: Shows database details and tables

3. **Migration Table Access**
   ```bash
   php artisan migrate:status
   ```
   Expected: Can read migration table successfully

4. **Sample Query Test**
   ```bash
   php artisan tinker --execute="echo 'User count: ' . DB::table('users')->count();"
   ```
   Expected: Returns user count without errors

### Cache Functionality

1. **Cache Driver Test**
   ```bash
   php artisan tinker --execute="Cache::put('test', 'value', 60); echo Cache::get('test');"
   ```
   Expected: Returns "value"

2. **Basic Operations Test**
   ```bash
   php artisan tinker --execute="Cache::put('test', 'value', 60); echo 'Set: ' . (Cache::has('test') ? 'OK' : 'FAIL'); echo ' Get: ' . Cache::get('test'); Cache::forget('test'); echo ' Delete: ' . (Cache::has('test') ? 'FAIL' : 'OK');"
   ```
   Expected: Set: OK Get: value Delete: OK

3. **Sleeper API Service Cache Test**
   ```bash
   php artisan tinker --execute="echo json_encode(app('App\Services\SleeperApiService')->getCacheStats());"
   ```
   Expected: Returns cache statistics JSON

4. **Configuration Loading Test**
   ```bash
   php artisan tinker --execute="echo 'Base URL: ' . config('sleeper.base_url');"
   ```
   Expected: Returns configured base URL

## Troubleshooting

### Common Issues

#### Database Connection Failed

**Symptoms**: `SQLSTATE[HY000] [2002] Connection refused`

**Solutions**:
1. Ensure database service is running
   ```bash
   brew services list | grep mysql
   ```
2. Check database credentials in `.env`
3. Verify database exists
4. Check firewall settings

#### Migration Errors

**Symptoms**: `Table already exists` or `Table doesn't exist`

**Solutions**:
1. Reset migrations: `php artisan migrate:reset`
2. Fresh start: `php artisan migrate:fresh`
3. Check migration files in `database/migrations/`

#### Cache Not Working

**Symptoms**: Cache operations fail or return unexpected results

**Solutions**:
1. Verify cache driver in `.env`
2. Check cache table exists: `php artisan migrate:status`
3. Clear cache: `php artisan cache:clear`
4. Verify cache configuration

#### Sleeper API Service Errors

**Symptoms**: Service methods return null or throw errors

**Solutions**:
1. Check Sleeper API configuration in `.env`
2. Verify cache is working
3. Check Laravel logs: `tail -f storage/logs/laravel.log`
4. Test API endpoints manually

### Performance Issues

#### Slow Database Queries

1. Check database indexes
2. Use `php artisan db:monitor` to monitor connections
3. Consider query optimization

#### Cache Performance

1. Switch to Redis for production: `CACHE_STORE=redis`
2. Monitor cache hit rates
3. Adjust TTL values based on usage patterns

## Production Considerations

### Environment Variables

1. Set `APP_ENV=production`
2. Set `APP_DEBUG=false`
3. Use strong, unique `APP_KEY`
4. Configure production database credentials
5. Set appropriate cache TTL values

### Database

1. Use MySQL or PostgreSQL for production
2. Configure connection pooling
3. Set up database backups
4. Monitor database performance

### Cache

1. Use Redis for production caching
2. Configure cache persistence
3. Set up cache monitoring
4. Implement cache warming strategies

### Security

1. Ensure `.env` is not committed to version control
2. Use strong database passwords
3. Configure proper file permissions
4. Set up SSL/TLS for production

## Support

If you encounter issues not covered in this guide:

1. Check the Laravel documentation
2. Review project logs in `storage/logs/`
3. Check GitHub issues
4. Contact the development team

## Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Vue.js Documentation](https://vuejs.org/guide/)
- [Sleeper API Documentation](https://docs.sleeper.com/)
- [Project README](../README.md)
- [Development Log](../DEVELOPMENT_LOG.md) 