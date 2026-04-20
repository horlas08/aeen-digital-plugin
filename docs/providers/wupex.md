# Wupex Full API Features

Wupex serves as a B2B digital repository for retrieving global gift card codes via "pull-code" transactions.

## Authentication
Base URL: `https://service.wupex.com/api` (Production)
Header: `x-api-key: YOUR_API_KEY`

## Endpoints

### 1. Product Catalog
* **List All Products**
  * `GET /products` (Returns SKUs, fixed array of `face_value`, `price`, `stock_status`, `brand`, `country`)

### 2. Order Management
* **Pull Codes (Purchase)**
  * `POST /order/pull-codes` (Payload format is an array of objects `[{merchant, sku, quantity, custom_id}]`)
* **Order Query**
  * `GET /order/{orderId}` (Check if an asynchronous pull request was finalized)

### 3. Wallet
* **Customer Balance**
  * `GET /customer/balance` (Retrieve total available `balance`, `currency`, and current `credit_limit`)
