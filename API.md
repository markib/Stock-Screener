# Stock Screener API Documentation

## Base URL

```
http://localhost:8000/api
```

## Authentication

Currently no authentication required for development. Set `ANTHROPIC_API_KEY` in `.env` for AI features.

---

## Stocks API

### List All Stocks

```
GET /api/stocks
```

**Query Parameters:**
- `sector` - Filter by sector (e.g., "Technology", "Healthcare")
- `with_prices` - Include price data (`true`/`false`)

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "symbol": "AAPL",
      "name": "Apple Inc.",
      "sector": "Technology",
      "industry": "Consumer Electronics",
      "market_cap": 2800000000000,
      "pe_ratio": 28.5,
      "dividend_yield": 0.55,
      "price": 300.50,
      "is_active": true
    }
  ],
  "meta": {
    "current_page": 1,
    "last_page": 1,
    "total": 6
  }
}
```

---

### Get Stock Details

```
GET /api/stocks/{symbol}
```

**Example:** `GET /api/stocks/AAPL`

**Response:**
```json
{
  "data": {
    "id": 1,
    "symbol": "AAPL",
    "name": "Apple Inc.",
    "sector": "Technology",
    "industry": "Consumer Electronics",
    "market_cap": 2800000000000,
    "pe_ratio": 28.5,
    "dividend_yield": 0.55,
    "week_52_high": 300.92,
    "week_52_low": 193.46,
    "is_active": true,
    "prices": [
      {
        "price": 300.50,
        "open": 299.00,
        "day_high": 301.00,
        "day_low": 298.50,
        "volume": 29421803,
        "timestamp": "2026-05-13T10:30:00Z"
      }
    ]
  }
}
```

---

### Sync Stock from Yahoo Finance

```
POST /api/stocks/{symbol}/sync
```

**Example:** `POST /api/stocks/AAPL/sync`

**Response:**
```json
{
  "message": "Stock synced successfully",
  "data": {
    "symbol": "AAPL",
    "name": "Apple Inc.",
    "price": 300.50,
    "sector": "Technology"
  }
}
```

---

### Get Historical Prices

```
GET /api/stocks/{symbol}/history
```

**Query Parameters:**
- `days` - Number of days of history (default: 30)

**Example:** `GET /api/stocks/AAPL/history?days=90`

**Response:**
```json
{
  "data": [
    {
      "price": 295.30,
      "open": 294.00,
      "day_high": 296.50,
      "day_low": 293.80,
      "volume": 25678900,
      "timestamp": "2026-04-15T16:00:00Z"
    }
  ],
  "meta": {
    "symbol": "AAPL",
    "days": 90
  }
}
```

---

### AI Stock Analysis

```
POST /api/stocks/{symbol}/analyze
```

Requires `ANTHROPIC_API_KEY` environment variable.

**Response:**
```json
{
  "message": "Analysis completed",
  "data": {
    "symbol": "AAPL",
    "analysis": {
      "insight": "Apple shows strong fundamentals...",
      "recommendation": "Buy",
      "risk_level": "Medium"
    }
  }
}
```

---

## Screening API

### Run Stock Screening

```
POST /api/screen/run
```

**Request Body:**
```json
{
  "criteria": [
    {"field": "pe_ratio", "operator": "lt", "value": 20},
    {"field": "price", "operator": "lt", "value": 300}
  ]
}
```

**Response:**
```json
{
  "message": "Screening completed",
  "data": {
    "id": 25,
    "name": "Screening 2026-05-13 17:44",
    "criteria_snapshot": [
      {"field": "pe_ratio", "operator": "lt", "value": "20"}
    ],
    "stocks_matched": [
      {"symbol": "JPM", "name": "JPMorgan Chase"},
      {"symbol": "JNJ", "name": "Johnson & Johnson"},
      {"symbol": "XOM", "name": "Exxon Mobil"}
    ],
    "total_found": 3,
    "created_at": "2026-05-13T17:44:28+00:00"
  }
}
```

---

### Get Screening Result

```
GET /api/screen/{id}
```

**Example:** `GET /api/screen/25`

---

### AI Analysis of Screening

```
POST /api/screen/{id}/analyze
```

**Response:**
```json
{
  "message": "Analysis completed",
  "data": {
    "screening_id": 25,
    "analysis": {
      "summary": "Found 3 value stocks with low PE ratios...",
      "recommendations": ["Consider JPM for dividend income", "JNJ offers healthcare exposure"]
    }
  }
}
```

---

### List Saved Criteria

```
GET /api/screen/criteria
```

---

### Create Screening Criteria

```
POST /api/screen/criteria
```

**Request Body:**
```json
{
  "name": "Value Stocks",
  "criteria": [
    {"field": "pe_ratio", "operator": "lt", "value": 20},
    {"field": "dividend_yield", "operator": "gte", "value": 2}
  ],
  "is_active": true
}
```

---

### Update Screening Criteria

```
PUT /api/screen/criteria/{id}
```

---

### Delete Screening Criteria

```
DELETE /api/screen/criteria/{id}
```

---

## Criteria Reference

### Available Fields

| Field | Type | Description |
|-------|------|-------------|
| `price` | float | Current stock price |
| `volume` | integer | Trading volume |
| `pe_ratio` | float | Price-to-earnings ratio |
| `market_cap` | float | Market capitalization |
| `dividend_yield` | float | Dividend yield percentage |
| `week_52_high` | float | 52-week high price |
| `week_52_low` | float | 52-week low price |

### Operators

| Operator | SQL Equivalent | Description |
|----------|---------------|-------------|
| `gt` | `>` | Greater than |
| `gte` | `>=` | Greater than or equal |
| `lt` | `<` | Less than |
| `lte` | `<=` | Less than or equal |
| `eq` | `=` | Equal to |
| `neq` | `!=` | Not equal to |
| `between` | `BETWEEN` | Between two values (use `value_to`) |

### Example Combinations

**Low PE Value Stocks:**
```json
{"criteria": [{"field": "pe_ratio", "operator": "lt", "value": 15}]}
```

**High Dividend Yield:**
```json
{"criteria": [{"field": "dividend_yield", "operator": "gte", "value": 3}]}
```

**Price Range:**
```json
{"criteria": [
  {"field": "price", "operator": "between", "value": 50, "value_to": 200}
]}
```

**Multiple Criteria (AND):**
```json
{"criteria": [
  {"field": "pe_ratio", "operator": "lt", "value": 25},
  {"field": "price", "operator": "lt", "value": 500},
  {"field": "dividend_yield", "operator": "gt", "value": 0}
]}
```

---

## MCP Integration

### List MCP Tools

```
GET /api/mcp/tools
```

**Response:**
```json
{
  "tools": [
    {
      "name": "get_stock_price",
      "description": "Get current price for a stock symbol",
      "parameters": {"symbol": "string"}
    },
    {
      "name": "screen_stocks",
      "description": "Run stock screening with criteria",
      "parameters": {"criteria": "array"}
    }
  ]
}
```

---

### Execute MCP Tool

```
POST /api/mcp/execute
```

**Request Body:**
```json
{
  "tool": "screen_stocks",
  "parameters": {
    "criteria": [{"field": "pe_ratio", "operator": "lt", "value": 20}]
  }
}
```

---

## Error Responses

### 404 Not Found
```json
{
  "error": "Stock not found"
}
```

### 500 Server Error
```json
{
  "error": "Failed to sync stock"
}
```

### 422 Validation Error
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "criteria.0.field": ["The criteria.0.field field is required."]
  }
}
```

---

## Rate Limits

No rate limits currently enforced in development mode. For production, implement API throttling in `app/Http/Kernel.php`.