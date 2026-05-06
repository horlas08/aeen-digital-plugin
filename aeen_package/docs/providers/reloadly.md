# Reloadly Full API Features (Exhaustive List)

This document provides a comprehensive list of all supported endpoints for the Reloadly Airtime, Gift Cards, and Utility Payments APIs, cross-referenced with the official documentation.

## Authentication
- **Base URL**: `https://auth.reloadly.com`
- `POST /oauth/token` (Create Access Token: client_credentials grant)

---

## 1. Airtime API
**Production URL**: `https://topups.reloadly.com`  
**Sandbox URL**: `https://topups-sandbox.reloadly.com`

### General / Account
- `GET /accounts/balance` (View Account Balance)

### Locations / Countries
- `GET /countries` (List all supported countries)
- `GET /countries/{countryCode}` (Get specific country details)

### Operators
- `GET /operators` (List all mobile operators)
- `GET /operators/{operatorId}` (Get operator details by ID)
- `GET /operators/auto-detect/phone/{phone}/countries/{code}` (Identify operator from phone number)
- `GET /operators/countries/{countryCode}` (List operators in a specific country)
- `POST /operators/fx-rate` (Fetch current FX rate for an operator)
- `GET /operators/commissions` (List all operator commissions)
- `GET /operators/{operatorId}/commissions` (Get commission details for specific operator)

### Promotions
- `GET /promotions` (List all active promotions)
- `GET /promotions/{promotionId}` (Get promotion details by ID)
- `GET /promotions/countries/{countryCode}` (List promotions in a specific country)
- `GET /promotions/operators/{operatorId}` (List promotions for a specific operator)

### Top-ups (Purchase)
- `POST /topups` (Execute Synchronous Top-up)
- `POST /topups-async` (Execute Asynchronous Top-up)
- `GET /topups/{transactionId}/status` (Get Top-up status by transaction ID)

### Reports / History
- `GET /topups/reports/transactions` (List transaction history)
- `GET /topups/reports/transactions/{id}` (Get details of a specific transaction)

### MNP (Mobile Number Portability)
- `GET /mnp-lookup/operators` (Identify operator of a ported mobile number)
- `POST /mnp-lookup/operators` (Identify operator via POST request)

---

## 2. Gift Cards API
**Production URL**: `https://giftcards.reloadly.com`  
**Sandbox URL**: `https://giftcards-sandbox.reloadly.com`

### General / Account
- `GET /accounts/balance` (View Account Balance)

### Catalog
- `GET /categories` (List all gift card categories)
- `GET /countries` (List all countries supported for gift cards)
- `GET /products` (List all available gift card products)
- `GET /products/{productId}` (Get product details & denominations)
- `GET /products/countries/{countryCode}` (List gift cards available in a country)

### Discounts
- `GET /discounts` (List products with available discounts)
- `GET /discounts/products/{productId}` (Get discount details for a specific card)

### Redemption
- `GET /redeem/instructions` (List all instructions for card redemption)
- `GET /redeem/instructions/products/{id}` (How to redeem a specific gift card)

### Orders (Purchase)
- `POST /orders` (Order/Purchase a gift card)

### Reports / History
- `GET /reports/transactions` (List history of gift card purchases)
- `GET /reports/transactions/{id}` (Get transaction details by ID)

---

## 3. Utility Payments API
**Production URL**: `https://utilities.reloadly.com`  
**Sandbox URL**: `https://utilities-sandbox.reloadly.com`

### General / Account
- `GET /accounts/balance` (View Account Balance)

### Billers
- `GET /billers` (List all supported utility billers)
- `GET /billers/{billerId}` (Get specific details for a utility provider)
- `GET /billers/{billerId}/subscribers/{account}` (Verify Subscriber: Validate account/meter number)

### Payments
- `POST /pay` (Execute utility bill payment)

### Reports / History
- `GET /reports/transactions` (List history of utility payments)
- `GET /reports/transactions/{id}` (Get transaction details by ID)
