# LikeCard Full API Features

LikeCard API connects digital merchants to mobile top-ups, gaming cards, and streaming services.

## Authentication
Base URL: `https://taxes.like4app.com/online/`
Methods: Payload-based authentication matching `email`, `password`, `deviceId`, and `securityCode`. 
Important: Purchases require an additional `hash` parameter combining `time`, `merchant_email`, `merchant_phone`, and `api_secret_key`.

## Endpoints

### 1. Catalog
* **Categories**
  * `POST /categories` (List card categories)
* **Products**
  * `POST /products` (List products by `categoryId`. Returns `sellPrice`, `currency`, `available_stock`)

### 2. Orders (Purchases)
* **Create Order**
  * `POST /create_order` (Payload requires `productId`, `referenceId`, `time`, `hash`)
  * Returns the digital card details directly (e.g. Serial and PIN).
* **Order Details**
  * `POST /orders/details` (Retrieves info for previous orders using `orderId` or `referenceId`)

### 3. Account
* **Balance**
  * `POST /check_balance`
