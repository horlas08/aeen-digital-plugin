# YOUGotaGift (YGGG) Full API Documentation

YOUGotaGift (YGGG) is a leading provider for regional eGift cards in the MENA region and beyond. The API v2.4 offers advanced branding, personalization, and multi-channel delivery.

**Base URLs:**
- **Production**: `https://api.yougotagift.com/v2/`
- **Sandbox**: `https://sandbox.yougotagift.com/v2/`

**Authentication (HMAC-SHA256):**
Each request must include the following headers:
- `API-Key`: Your unique integration key.
- `Timestamp`: Current Unix timestamp.
- `X-Signature`: HMAC-SHA256 hash of the payload and timestamp.

---

## 1. Catalog & Discovery

### **List All Brands**
`GET /brands/`
Returns the full catalog of brands, products, and available denominations.

### **List Categories**
`GET /categories/`
Retrieves a list of industry categories (e.g., Retail, Entertainment).

### **List Supported Countries**
`GET /countries/`

### **Check Exchange Rates**
`GET /currencies/`

---

## 2. Order Management

### **Create eGift Order**
`POST /orders/`

Supports sophisticated delivery and personalization.

**Key Payload Fields:**
- `product_id`: Unique SKU.
- `quantity`: Number of cards.
- `recipient_details`: Object containing `email`, `mobile`, or `self` (direct).
- `personalization`: Object for `sender_name`, `message`, and `template_id`.
- `transaction_id`: Your unique reference for idempotency.

### **Retrieve Order Status & Codes**
`GET /orders/{order_id}/`

Returns the real-time status of an order and the voucher details (Link, Code, PIN).

### **Order List (History)**
`GET /orders/`
Supports date range filtering and status searches.

---

## 3. Account & Balance

### **Check Account Info**
`GET /account/`
Returns current balance, credit limit, and account status.

### **Balance Top-up (Programmatic)**
`POST /topup/`
Allows programmatic account funding.

---

## Technical Features
- **Personalized Messaging**: Use `personalization` to add custom text to digital cards.
- **Delivery Selection**: You can choose between YOUGotaGift sending the card via SMS/Email or the SDK retrieving the link for custom delivery.
- **Multi-Currency Support**: Prices are handled in the local currency of the brand, with overall accounting in the merchant's base currency.
