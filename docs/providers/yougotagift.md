# YouGotaGift Full API Features

YouGotaGift supplies enterprise digital gift cards across the MENA region.

## Authentication
Base URL: `https://business.yougotagift.com/api/v2/`
All request headers MUST contain an HMAC-SHA256 signature generated utilizing the `API_KEY` and `API_SECRET`.

## Endpoints

### 1. Brands & Catalog
* **List Brands**
  * `GET /brands/` (Lists available gift card brands)
  * Return data includes acceptable denominations, currency, validity length, and eGift template codes.

### 2. Orders (Purchases)
* **Create Order**
  * `POST /orders/` (Payload requires `brand_code`, `amount`, `quantity`, `external_id`, `recipient_name`, and `recipient_email`)
* **Get Order Details**
  * `GET /orders/{external_id}/` (Retrieves full delivery status, code/link to the eGift)
* **Cancel/Refund Request** (If available and configured for your merchant account)

### 3. Account Activity
* **Account Balance & Info**
  * `GET /account/` (Returns `working_balance` and `overdraft_limit`)
