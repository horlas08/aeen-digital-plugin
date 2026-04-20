# Reloadly Full API Features

Reloadly provides API access to Airtime, Gift Cards, and Utility payments. This document outlines every major endpoint we will support in the SDK.

## Authentication
- `POST /oauth/token` (Base URL: `auth.reloadly.com`)

## 1. Airtime API
Base URL: `https://topups.reloadly.com`

### Endpoints
* **Countries**
  * `GET /countries` (List all supported countries)
  * `GET /countries/{iso}` (Get country by ISO code)
* **Operators**
  * `GET /operators` (List all operators, filter by `page`, `size`, `includeBundles`)
  * `GET /operators/{operatorId}` (Get operator details)
  * `GET /operators/auto-detect/phone/{phone}/countries/{countryCode}` (Auto-detect operator by phone)
* **Promotions**
  * `GET /promotions` (List all promotions)
  * `GET /promotions/{promotionId}` (Get promotion by ID)
* **Top-ups (Purchase)**
  * `POST /topups` (Create Top-up: requires `operatorId`, `amount`, `recipientPhone.number`, `recipientPhone.countryCode`)
* **Reports / Transactions**
  * `GET /topups/reports/transactions` (List transaction history)
  * `GET /topups/reports/transactions/{transactionId}` (Get specific transaction)
* **Account Balance**
  * `GET /accounts/balance` (Get Airtime account balance)

## 2. Gift Cards API
Base URL: `https://giftcards.reloadly.com`

### Endpoints
* **Products (Brands & Items)**
  * `GET /products` (List gift cards, filters: `countryCode`, `productName`)
  * `GET /products/{productId}` (Get product details & denominations)
* **Orders (Purchase)**
  * `POST /orders` (Order a gift card: requires `productId`, `quantity`, `unitPrice`, `recipientEmail`)
* **Reports & Status**
  * `GET /reports/transactions` (List gift card transactions)
  * `GET /reports/transactions/{transactionId}` (Get gift card transaction details)
* **Discounts**
  * `GET /discounts` (List applicable discounts per product)
* **Account Balance**
  * `GET /accounts/balance` (Get Gift Cards account balance)

## 3. Utility Payments API
Base URL: `https://utilities.reloadly.com`

### Endpoints
* **Billers**
  * `GET /billers` (List all billers, filters: `type`, `country`)
  * `GET /billers/{billerId}` (Get biller details, exact requirements)
* **Account Verification**
  * `POST /accounts/verify` (Lookup customer subscriber details for a specific biller)
* **Payments (Pay Bill)**
  * `POST /pay` (Execute bill payment: requires `billerId`, `amount`, `subscriberNumber`)
* **Reports**
  * `GET /transactions` (List utility transactions)
  * `GET /transactions/{transactionId}`
* **Account Balance**
  * `GET /accounts/balance` (Get Utility account balance)
