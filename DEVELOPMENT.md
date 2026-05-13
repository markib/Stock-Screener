# Development Guide

This guide helps developers set up and work on the Stock Screener application.

## Prerequisites

- PHP 8.4+
- Composer
- SQLite (default) or PostgreSQL
- Node.js (optional, for frontend assets)

## Setup

### 1. Clone and Install

```bash
cd stock-screener-app
composer install
```

### 2. Environment Configuration

```bash
cp .env.example .env
php artisan key:generate
```

### 3. Database Setup

```bash
# For SQLite (default)
php artisan migrate

# For PostgreSQL
# Update .env:
#   DB_CONNECTION=pgsql
#   DB_HOST=127.0.0.1
#   DB_PORT=5432
#   DB_DATABASE=stock_screener
#   DB_USERNAME=your_user
#   DB_PASSWORD=your_password

php artisan migrate
```

### 4. Seed Sample Data (Optional)

```bash
php artisan tinker --execute="
\$stocks = [
    ['symbol' => 'AAPL', 'name' => 'Apple Inc.', 'sector' => 'Technology', 'pe_ratio' => 28.5],
    ['symbol' => 'MSFT', 'name' => 'Microsoft Corp.', 'sector' => 'Technology', 'pe_ratio' => 35.2],
    ['symbol' => 'GOOGL', 'name' => 'Alphabet Inc.', 'sector' => 'Technology', 'pe_ratio' => 24.1],
    ['symbol' => 'JPM', 'name' => 'JPMorgan Chase', 'sector' => 'Financial', 'pe_ratio' => 10.8],
    ['symbol' => 'JNJ', 'name' => 'Johnson & Johnson', 'sector' => 'Healthcare', 'pe_ratio' => 15.4],
    ['symbol' => 'XOM', 'name' => 'Exxon Mobil', 'sector' => 'Energy', 'pe_ratio' => 14.2],
];

foreach (\$stocks as \$data) {
    \$stock = App\Models\Stock::create(array_merge(\$data, ['is_active' => true]));
    echo \"Created: {\$stock->symbol}\\n\";
}
"
```

### 5. Sync Real Stock Data

```bash
# Sync all stocks from Yahoo Finance
php artisan tinker --execute="
\$service = app(App\Services\YahooFinanceService::class);
foreach (['AAPL', 'MSFT', 'GOOGL', 'JPM', 'JNJ', 'XOM'] as \$symbol) {
    \$stock = \$service->syncStock(\$symbol);
    echo \"Synced {\$stock->symbol}: \${\$stock->latestPrice?->price}\\n\";
}
"
```

## Running the Application

### Development Server

```bash
php artisan serve
```

Access at: `http://localhost:8000`

### Admin Panel

```bash
php artisan filament:install
```

Access at: `http://localhost:8000/admin`

## Working with the Code

### Project Structure

```
stock-screener-app/
├── app/
│   ├── AI/
│   │   └── StockAnalysisAgent.php    # AI analysis logic
│   ├── Filament/
│   │   └── Resources/                 # Admin panel resources
│   ├── Http/
│   │   ├── Controllers/Api/           # API controllers
│   │   └── Resources/                 # API resource classes
│   ├── Jobs/                          # Background jobs
│   ├── Models/                        # Eloquent models
│   └── Services/
│       ├── YahooFinanceService.php    # Stock data fetching
│       └── StockScreenerService.php   # Screening logic
├── config/                            # Laravel config
├── database/
│   ├── migrations/                     # Database schema
│   └── seeders/                        # Database seeders
├── routes/
│   ├── api.php                        # API routes
│   └── web.php                        # Web routes
└── tests/                             # Unit tests
```

### Key Services

#### YahooFinanceService

Fetches stock data from Yahoo Finance API.

```php
// Sync a stock
$stock = $yahooFinance->syncStock('AAPL');

// Get historical prices
$prices = $yahooFinance->getHistoricalPrices('AAPL', 30);
```

#### StockScreenerService

Runs stock screening based on criteria.

```php
$criteria = [
    ['field' => 'price', 'operator' => 'lt', 'value' => 300],
    ['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20],
];

$stocks = $screener->applyCriteria($criteria);

// Create and save screening result
$result = $screener->screen($criteria);
```

### Adding New Screening Fields

1. Add the field to the `stocks` table migration if needed
2. Update `Stock` model `$fillable` array
3. Update `StockScreenerService::mapOperator()` if using custom operators
4. Test the new field with API

### Adding New API Endpoints

1. Create controller in `app/Http/Controllers/Api/`
2. Add route in `routes/api.php`
3. Create API Resource class in `app/Http/Resources/`

Example:

```php
// routes/api.php
Route::get('/new-endpoint', [NewController::class, 'index']);
```

## Testing

### Run Tests

```bash
php artisan test
```

### Test API Endpoints

```bash
# List stocks
curl http://localhost:8000/api/stocks

# Sync stock
curl -X POST http://localhost:8000/api/stocks/AAPL/sync

# Run screening
curl -X POST http://localhost:8000/api/screen/run \
  -H "Content-Type: application/json" \
  -d '{"criteria": [{"field": "price", "operator": "lt", "value": 300}]}'
```

### Tinker (Interactive Console)

```bash
php artisan tinker
```

```php
// Query stocks
App\Models\Stock::all()->take(5);

// Test screening
$service = app(App\Services\StockScreenerService::class);
$service->applyCriteria([['field' => 'pe_ratio', 'operator' => 'lt', 'value' => 20]]);
```

## Troubleshooting

### Yahoo Finance API Issues

If stock sync fails, check:
1. Internet connectivity
2. Yahoo Finance API status (may be rate-limited)
3. Logs in `storage/logs/laravel.log`

### Database Issues

```bash
# Reset database
php artisan migrate:fresh --seed

# Check migrations status
php artisan migrate:status
```

### Clear Cache

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## Deployment

### Production Checklist

1. Set `APP_ENV=production`
2. Set `APP_DEBUG=false`
3. Configure database (PostgreSQL recommended)
4. Set `ANTHROPIC_API_KEY`
5. Run `php artisan config:cache`
6. Set up queue worker: `php artisan queue:work`
7. Set up scheduler: `php artisan schedule:work`

### Nginx Configuration

```nginx
location / {
    try_files $uri $uri/ /index.php?$query_string;
}

location ~ \.php$ {
    fastcgi_pass unix:/var/run/php/php8.4-fpm.sock;
    fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    include fastcgi_params;
}
```

## Useful Commands

```bash
# Clear all caches
php artisan optimize:clear

# List all routes
php artisan route:list

# Create new controller
php artisan make:controller Api/NewController

# Create new model with migration
php artisan make:model Stock -m

# Create new API resource
php artisan make:resource StockResource

# Run pending migrations
php artisan migrate

# Rollback last migration
php artisan migrate:rollback
```