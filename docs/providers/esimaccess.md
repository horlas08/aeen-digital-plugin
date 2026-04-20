# EsimAccess Full API Features

EsimAccess provides APIs for ordering, managing, and topping up eSIM data profiles globally.

## Authentication
Base URL: `https://api.esimaccess.com/api/v1/`
Headers required:
- `AccessCode: YOUR_ACCESS_CODE`
- `Signature: HMAC_SIGNATURE`

## Endpoints

### 1. Catalog & Packages
* **List Data Packages**
  * `GET /packages` (Filters: `locationCode`, `type`. Returns location, duration, volume, price, support features)

### 2. Orders (Purchases)
* **Create Single Order**
  * `POST /orders` (Payload: `packageCode`, `count`, `transactionId`)
* **Create Batch Order**
  * `POST /batch/orders` (Allows purchasing up to 100 eSIMs simultaneously)
* **Get Order Details**
  * `GET /orders/{orderNo}` (Returns eSIM credentials like `iccid`, `matchingId`, `smdpAddress`, `qrCodeUrl`)

### 3. eSIM Management
* **Suspend eSIM**
  * `POST /orders/{iccid}/suspend`
* **Unsuspend eSIM**
  * `POST /orders/{iccid}/unsuspend`
* **Check Data Usage**
  * `GET /orders/{iccid}/usage` (Returns total, used, and remaining data)
* **Top-up Existing eSIM**
  * `POST /orders/{iccid}/topup` (Payload: `packageCode` to add more data to an active ICCID)

### 4. Account
* **Check Balance**
  * `GET /account/balance` (Returns available credit limit and wallet balance)
