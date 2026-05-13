<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Stock Screener Application

A full-featured stock screening application built with Laravel 13, Filament v4, and AI-powered analysis capabilities.

## Tech Stack

- **Backend:** Laravel 13 with PHP 8.4
- **Admin Panel:** Filament v4
- **Database:** SQLite (development), PostgreSQL (production)
- **AI:** Anthropic API for stock analysis
- **Stock Data:** Yahoo Finance API

## Quick Start

```bash
cd stock-screener-app

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Start development server
php artisan serve
```

## Configuration

### Environment Variables

Create a `.env` file with the following:

```env
APP_NAME="Stock Screener"
APP_ENV=local
APP_KEY=your_generated_key
APP_DEBUG=true

DB_CONNECTION=sqlite
DB_DATABASE=/path/to/database.sqlite

# AI Analysis (optional)
ANTHROPIC_API_KEY=your_api_key
```

## Features

### Stock Data Management
- Sync stocks from Yahoo Finance
- Real-time price updates
- Historical price data storage
- Sector and industry classification

### Screening Engine
- Filter by price, volume, PE ratio, market cap
- Multiple criteria groups with AND/OR logic
- Save and manage screening criteria
- Historical screening results

### AI Analysis
- Generate investment insights for stocks
- AI-powered screening result analysis
- Risk assessment and recommendations

### Admin Panel
- Filament-powered admin interface at `/admin`
- Manage stocks, criteria, and screening results

## API Endpoints

### Stocks

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/stocks` | List all stocks (paginated) |
| GET | `/api/stocks/{symbol}` | Get stock details |
| POST | `/api/stocks/{symbol}/sync` | Sync from Yahoo Finance |
| GET | `/api/stocks/{symbol}/history` | Get historical prices |
| POST | `/api/stocks/{symbol}/analyze` | AI analysis |

### Screening

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/screen/run` | Run stock screening |
| GET | `/api/screen/{id}` | Get screening results |
| POST | `/api/screen/{id}/analyze` | AI analysis of results |
| GET | `/api/screen/criteria` | List saved criteria |
| POST | `/api/screen/criteria` | Create screening criteria |

## API Examples

### Sync a stock from Yahoo Finance

```bash
curl -X POST http://localhost:8000/api/stocks/AAPL/sync
```

### Run a screening

```bash
curl -X POST http://localhost:8000/api/screen/run \
  -H "Content-Type: application/json" \
  -d '{"criteria": [{"field": "price", "operator": "lt", "value": 300}]}'
```

## Screening Criteria

### Available Fields

| Field | Description | Example |
|-------|-------------|---------|
| `price` | Current stock price | `< 300` |
| `volume` | Trading volume | `> 1000000` |
| `pe_ratio` | Price-to-earnings ratio | `< 20` |
| `market_cap` | Market capitalization | `> 1000000000` |

### Operators

| Operator | Description |
|----------|-------------|
| `gt` | Greater than |
| `lt` | Less than |
| `gte` | Greater than or equal |
| `lte` | Less than or equal |
| `eq` | Equal to |

### Example Criteria

```json
{
  "criteria": [
    {"field": "price", "operator": "lt", "value": 300},
    {"field": "pe_ratio", "operator": "lt", "value": 20}
  ]
}
```

## Commands

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# List API routes
php artisan route:list --path=api

# Install Filament admin
php artisan filament:install
```

## Directory Structure

```
stock-screener-app/
├── app/
│   ├── AI/
│   │   └── StockAnalysisAgent.php    # AI stock analysis
│   ├── Filament/
│   │   ├── Resources/               # Admin resources
│   │   └── Pages/                   # Admin pages
│   ├── Http/
│   │   └── Controllers/Api/        # REST API controllers
│   ├── Models/                      # Eloquent models
│   └── Services/
│       ├── YahooFinanceService.php  # Stock data fetching
│       └── StockScreenerService.php # Screening logic
└── routes/
    └── api.php                      # API routes
```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).