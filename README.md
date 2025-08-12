# Fantasy Football Dashboard

A comprehensive Fantasy Football Dashboard built with Laravel backend and Vue.js frontend, integrating with the Sleeper API to provide league management, player analysis, and performance tracking.

## 🏗️ Architecture

- **Backend**: Laravel 12 (PHP 8.1+)
- **Frontend**: Vue.js 3 with Composition API
- **Build Tool**: Vite
- **Styling**: Tailwind CSS
- **Database**: MySQL 8.0+
- **Testing**: PHPUnit (Laravel) + Vitest (Vue.js)

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js 18 or higher
- MySQL 8.0 or higher
- Git

## 🚀 Quick Start

### Git Setup (For Contributors)
If you're contributing to this project:

1. **Fork the Repository**
   - Go to [https://github.com/RyanHaughee/fantasy-dashboard](https://github.com/RyanHaughee/fantasy-dashboard)
   - Click "Fork" to create your own copy

2. **Clone Your Fork**
   ```bash
   git clone https://github.com/YOUR_USERNAME/fantasy-dashboard.git
   cd fantasy-dashboard
   ```

3. **Add Upstream Remote**
   ```bash
   git remote add upstream https://github.com/RyanHaughee/fantasy-dashboard.git
   ```

4. **Create Feature Branch**
   ```bash
   git checkout -b feature/your-feature-name
   ```

5. **Push and Create Pull Request**
   ```bash
   git push origin feature/your-feature-name
   # Then create PR on GitHub
   ```

### 1. Clone the Repository
```bash
git clone https://github.com/RyanHaughee/fantasy-dashboard.git
cd fantasy-dashboard
```

### 2. Install Dependencies
```bash
npm run install:all
```

### 3. Environment Setup
```bash
# Copy environment configuration
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database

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
npm run dev
```

This will start both:
- Laravel backend at `http://localhost:8000`
- Vue.js frontend at `http://localhost:5173`

## 📁 Project Structure

```
fantasy-dashboard/
├── app/                    # Laravel application logic
├── database/              # Database migrations and seeders
├── frontend/              # Vue.js frontend application
│   ├── src/
│   │   ├── components/    # Vue components
│   │   ├── router/        # Vue Router configuration
│   │   ├── stores/        # Pinia stores
│   │   └── assets/        # CSS, images, etc.
│   ├── package.json       # Frontend dependencies
│   └── vite.config.js     # Vite configuration
├── routes/                # Laravel API routes
├── tests/                 # Laravel tests
├── package.json           # Root package.json with scripts
└── composer.json          # Laravel dependencies
```

## 🛠️ Available Scripts

### Root Package.json Scripts
- `npm run dev` - Start both Laravel and Vue.js development servers
- `npm run dev:laravel` - Start only Laravel development server
- `npm run dev:vue` - Start only Vue.js development server
- `npm run build` - Build Vue.js frontend for production
- `npm run test` - Run all tests (Laravel + Vue.js)
- `npm run install:all` - Install all dependencies

## 🔧 Troubleshooting

### Common Issues

#### Database Connection Failed
- Ensure database service is running
- Check database credentials in `.env`
- Verify database exists
- For MySQL: `brew services start mysql`

#### Cache Not Working
- Verify cache driver in `.env`
- Check cache table exists: `php artisan migrate:status`
- Clear cache: `php artisan cache:clear`

#### Environment Configuration
- Ensure `.env` file exists and has correct values
- Run `php artisan config:clear` after changes
- Check Laravel logs: `tail -f storage/logs/laravel.log`

### Verification Commands
```bash
# Test database connection
php artisan migrate:status

# Test cache functionality
php artisan tinker --execute="Cache::put('test', 'value', 60); echo Cache::get('test');"

# Check Sleeper API service
php artisan tinker --execute="echo json_encode(app('App\Services\SleeperApiService')->getCacheStats());"
```

For detailed troubleshooting, see [Environment Setup Guide](docs/ENVIRONMENT_SETUP.md).

### Laravel Commands
- `php artisan serve` - Start Laravel development server
- `php artisan test` - Run Laravel tests
- `php artisan migrate` - Run database migrations
- `php artisan migrate:rollback` - Rollback migrations

### Vue.js Commands
- `cd frontend && npm run dev` - Start Vue.js development server
- `cd frontend && npm run build` - Build for production
- `cd frontend && npm run test` - Run Vue.js tests

## 🧪 Testing

### Laravel Tests
```bash
php artisan test
```

### Vue.js Tests
```bash
cd frontend
npm run test
```

### Run All Tests
```bash
npm run test
```

## 🔧 Development

### Backend Development
- Laravel follows standard MVC architecture
- API routes are defined in `routes/api.php`
- Models are in `app/Models/`
- Controllers are in `app/Http/Controllers/`
- Services are in `app/Services/`

### Frontend Development
- Vue.js 3 with Composition API
- TypeScript for type safety
- Tailwind CSS for styling
- Pinia for state management
- Vue Router for navigation

## 📊 API Integration

The dashboard integrates with the [Sleeper API](https://docs.sleeper.com/) to provide:
- User authentication
- League information
- Roster management
- Player data and statistics
- Matchup tracking
- Transaction history

## 🚀 Deployment

### Production Build
```bash
npm run build
```

### Environment Variables
Ensure all production environment variables are set in your production `.env` file.

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests for new functionality
5. Ensure all tests pass
6. Submit a pull request

## 📝 License

This project is licensed under the MIT License.

## 🆘 Support

For support and questions, please open an issue in the repository.
