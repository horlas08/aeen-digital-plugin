# Wupex Full API Documentation

Wupex is a premium B2B digital repository for global gift card codes, utilizing a "Pull Code" transaction model.

**Base URLs:**
- **Production**: `https://service.wupex.com/api`
- **Sandbox**: `https://sandbox-service.wupex.com/api`

**Authentication:**
- Header: `x-api-key: {YOUR_API_KEY}`
- Header: `Accept-Language: en-US` (Optional)

---

## 1. Product Catalog

### **List Products**
`POST /api/product/merchant/invited/list`

Retrieves the exhaustive list of available products with metadata. Supports search and pagination.

**Payload:**
```json
{
  "search": "amazon",
  "category_id": 1, 
  "type_id": 2,
  "page": 1,
  "per_page": 20
}
```

**Key Response Fields:**
- `id`: Internal product ID.
- `name`: Product title (e.g., "Amazon US $10").
- `face_value`: The nominal value of the card.
- `price`: Your merchant price.
- `category`: Category object.
- `type`: Type object (Gift Card, Game Top-up, etc.).

---

## 2. Order Management

### **Pull Codes (Purchase)**
`POST /api/order/pull-codes`

Creates a request to purchase and retrieve digital codes immediately.

**Payload:**
```json
{
  "product_id": "PU-US-10",
  "quantity": 1
}
```

### **Order Details**
`POST /api/order/detail`

Retrieves the full status and purchased vouchers for a specific order.

**Payload:**
```json
{
  "order_id": "ORD-12345678"
}
```

### **Order History**
`POST /api/order/list`

Lists all past merchant orders.

**Payload:**
```json
{
  "page": 1,
  "per_page": 20,
  "from_date": "2023-01-01",
  "to_date": "2023-12-31"
}
```

---

## 3. Account Services

### **Check Balance**
`GET /api/customer/balance`

Retrieves current wallet status.

**Response:**
```json
{
  "credit_balance": 500.00,
  "combined_balance": 500.00,
  "currency": "USD"
}
```

---

## Technical Notes
- **Pull Code Model**: Most transactions are synchronous; however, if an order is stalled, use `order/detail` to poll.
- **Price Handling**: Prices are returned as floats in the account's currency.
- **Filtering**: There are no separate endpoints for Categories/Types; they are embedded in the product objects. Filtering is done via `category_id` and `type_id` in the listing request.
