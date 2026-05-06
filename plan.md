# Aeen Digital — Full Ecommerce Refactor Plan

---

## 1. Current State Analysis

### What Exists (Working)
| Layer | Component | Status |
|---|---|---|
| **Package** | `aeen_package` — 4 provider drivers (Reloadly, LikeCard, Wupex, YouGotaGift, EsimAccess) | ✅ Working |
| **Package** | `DigitalProductCatalog` — merges products from all providers, picks best price | ✅ Working |
| **Package** | `OrderFulfiller` — dispatches to cheapest provider, failover to next | ✅ Working |
| **Package** | `TransactionData` DTO — returns `transactionId`, `pinCode`, `cardNumber`, `qrCodeUrl` | ✅ Working |
| **Artisan** | `store:sync-catalog` — syncs 2786 products from providers into `products` table | ✅ Fixed |
| **Admin** | `DigitalProductResource` — basic product view/edit in Filament | ✅ Basic |
| **Admin** | Filament Ecommerce plugin (Orders) — shows all orders | ✅ Basic |
| **Admin** | Filament Invoices plugin — shows invoices | ✅ Working |
| **Admin** | Filament Payments plugin — shows payment gateways | ✅ Working |
| **Storefront** | Product listing with search and category filter | ✅ Working |
| **Storefront** | Product detail with recipient input + add-to-cart | ✅ Working |
| **Storefront** | Session-based cart | ✅ Working |
| **Storefront** | Checkout with payment gateway redirect | ✅ Working |
| **Storefront** | User dashboard (orders, profile) | ✅ Basic |
| **Jobs** | `FulfillDigitalOrder` — triggered when order marked paid, calls `OrderFulfiller` | ✅ Working |
| **Models** | `App\Models\Account` shim for vendor compatibility | ✅ Working |
| **Invoices** | Auto-generated on checkout | ✅ Working |

### What Is Missing / Broken
| Area | Gap | Impact |
|---|---|---|
| **Fulfillment** | `FulfillDigitalOrder` stores results in `order_meta` but **no user-facing delivery UI** exists | Customer never sees their pin/code/card |
| **Fulfillment** | `$transaction->artifacts` and `$transaction->provider` are referenced but don't exist on `TransactionData` DTO | Job will **crash silently** on fulfillment |
| **Fulfillment** | Recipient info stored as order meta per `product_id` but `FulfillDigitalOrder` reads `order->phone` or `order->user->email` — **per-item recipient is ignored** | Wrong recipient for multi-item orders |
| **Admin** | All plugin features disabled: Coupons, Gift Cards, Referrals, Widgets, Accounts | Missing 80% of package features |
| **Admin** | `DigitalProductResource` has no: product code management, bulk operations, sync trigger, fulfillment log view | Incomplete admin tooling |
| **Admin** | No dashboard widgets (charts, revenue, order stats) | No business insight |
| **Storefront** | No Wishlist support | Missing feature |
| **Storefront** | No Coupon code input at checkout | Missing feature |
| **Storefront** | No Wallet / Gift Card payment option | Missing feature |
| **Storefront** | No product variants (denominations) UI on product detail | Missing feature |
| **Storefront** | No product comparison page | Missing feature |
| **Storefront** | No order tracking page | Missing feature |
| **Storefront** | Cart is session-only, not persisted to DB, not linked to user | Cart lost on logout |
| **Storefront** | Search history not tracked | Missing feature |
| **Storefront** | Product reviews not shown | Missing feature |
| **User Dashboard** | Fulfillment results (pins, codes, QR) not shown after payment | **Critical — users can't retrieve what they paid for** |
| **User Dashboard** | No invoice download link | Missing feature |
| **User Dashboard** | No wishlist tab | Missing feature |
| **User Dashboard** | No wallet balance/topup tab | Missing feature |
| **User Dashboard** | No referral code tab | Missing feature |
| **User Model** | Missing `phone`, `wallet_balance`, `referral_code` fields | Blocks wallet + referral features |
| **Database** | No `wishlists` table, no `search_histories` table | Blocks wishlist + search history |

---

## 2. Architecture Overview

```
Provider APIs (Reloadly, LikeCard, Wupex, YouGotaGift, EsimAccess)
        │
        ▼
  aeen_package (DigitalProductCatalog + OrderFulfiller)
        │                          │
  Catalog Sync             Fulfillment on Payment
  (products table)         (FulfillDigitalOrder Job)
        │                          │
        ▼                          ▼
  filament-ecommerce       TransactionData
  (Products, Orders)       (pinCode, cardNumber, qrCodeUrl)
        │                          │
        ▼                          ▼
  Filament Admin           OrderMeta (fulfillment_artifact_*)
  (DigitalProductResource) 
        │
        ▼
  Livewire Storefront (ProductList, ProductDetail, Cart, Checkout, Dashboard)
```

---

## 3. Implementation Plan

---

### Phase 1 — Fix Critical Bugs (Do First)

#### 1.1 Fix `TransactionData` DTO mismatch in `FulfillDigitalOrder`
- `$transaction->artifacts` and `$transaction->provider` do not exist on `TransactionData`
- Fix the job to only access real fields: `transactionId`, `status`, `pinCode`, `cardNumber`, `qrCodeUrl`, `message`
- Store each result correctly in `order_meta` keyed by item + index

#### 1.2 Fix Per-Item Recipient Delivery
- `FulfillDigitalOrder` must read `order->meta("recipient_for_product_{$product->id}")` per item, not `order->phone`
- This ensures airtime top-up goes to the right phone number per product

#### 1.3 Build the Fulfillment Result Delivery UI
- After payment succeeds and `FulfillDigitalOrder` completes, the user dashboard must show:
  - Pin code / card number
  - QR code image (if `qrCodeUrl` exists)
  - Transaction ID for support reference
  - Status badge (success / pending / failed)
- This is the **most critical missing piece** — users are paying but cannot retrieve their product

---

### Phase 2 — Admin Panel Completion

#### 2.1 Re-enable Filament Ecommerce Plugin Features
Update `AdminPanelProvider` to turn on:
- `useCoupon(true)` — discount code management
- `useGiftCard(true)` — gift card generation + tracking
- `useReferralCode(true)` — referral program management
- `useWidgets(true)` — sales charts and order stats
- `useSettings(true)` — store configuration
- `useOrderSettings(true)` — order statuses and prefixes
- `useAccounts(true)` / `showOrderAccount(true)` — link orders to customers

#### 2.2 Enhance `DigitalProductResource`
- Add "Sync Now" action button (triggers `store:sync-catalog` for selected driver)
- Add "Provider Details" tab showing `available_providers` from product meta (readable, not disabled)
- Add "Fulfillment Logs" tab on product — shows all transactions linked to this product from order meta
- Add "Product Codes" tab — for uploadable/manually entered pin codes (for providers that pre-supply codes)
- Add bulk actions: Activate/Deactivate, Resync selected products

#### 2.3 Add Custom Admin Resources
- **`FulfillmentLogResource`**: Table view of all fulfillment attempts across all orders (from `order_metas` where key starts with `fulfillment_artifact_`)
- **`ProviderBalanceWidget`**: Admin dashboard widget that calls each driver's `balance()` method and displays current provider wallet balances
- **`SalesByProviderWidget`**: Chart showing which providers are fulfilling most orders

#### 2.4 Order Resource Enhancements
- Add "Retry Fulfillment" action on failed orders
- Add "View Fulfillment" panel on order view — shows all `fulfillment_artifact_*` metas in readable format
- Add "Export Orders" and "Import Orders" bulk actions (already in filament-ecommerce, just enable)
- Enable Order Charts Widgets

---

### Phase 3 — User Model & Database Migrations

#### 3.1 Extend `users` table
```sql
ALTER TABLE users ADD COLUMN phone VARCHAR(20) NULLABLE;
ALTER TABLE users ADD COLUMN wallet_balance DECIMAL(10,2) DEFAULT 0;
ALTER TABLE users ADD COLUMN referral_code VARCHAR(20) UNIQUE NULLABLE;
ALTER TABLE users ADD COLUMN referred_by INT NULLABLE;
```

#### 3.2 Create `wishlists` table
```sql
CREATE TABLE wishlists (
  id INTEGER PRIMARY KEY,
  user_id INT NOT NULL,
  product_id INT NOT NULL,
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  UNIQUE(user_id, product_id)
);
```

#### 3.3 Create `search_histories` table
```sql
CREATE TABLE search_histories (
  id INTEGER PRIMARY KEY,
  user_id INT NULLABLE,
  query VARCHAR(255) NOT NULL,
  created_at TIMESTAMP
);
```

#### 3.4 Update `User` model
- Add `phone`, `wallet_balance`, `referral_code`, `referred_by` to `$fillable`
- Add `wallet()` helper method (deposit/withdraw)
- Add `wishlist()` hasMany relationship
- Add `referrals()` hasMany relationship
- Auto-generate `referral_code` on user creation (boot method)

---

### Phase 4 — Storefront Refactor

#### 4.1 Cart Refactor
- Persist cart to database when user is logged in (use `filament-ecommerce` Cart model or custom)
- Merge session cart into DB on login
- Show saved cart on next login
- Add quantity update in-cart (currently missing)
- Add coupon code input field with live validation

#### 4.2 Checkout Refactor
- Add coupon code application step
- Add "Pay with Wallet" option (check `user->wallet_balance >= total`)
- Add "Pay with Gift Card" code input option
- Pass per-item `recipient` properly from cart session into order meta
- Show itemized breakdown with discounts

#### 4.3 Product Detail Refactor
- Show product variants (different denominations fetched from `available_providers` in meta)
- Let user select denomination/variant, which updates price dynamically
- Add "Add to Wishlist" heart button (authenticated users only)
- Add "Compare" button
- Show product ratings/reviews section
- Show "You may also like" section (same category)

#### 4.4 Product Listing Refactor
- Add price range slider filter
- Add provider filter (from meta)
- Add "Trending" and "New" badges
- Track search queries to `search_histories` table
- Show "Previously Searched" chips on search focus

#### 4.5 New Pages / Routes
| Route | Component | Purpose |
|---|---|---|
| `/wishlist` | `Wishlist.php` | Show saved wishlist items |
| `/compare` | `ProductCompare.php` | Side-by-side product comparison |
| `/track/{uuid}` | `OrderTracking.php` | Public order status tracker |
| `/wallet` | `WalletTopup.php` (in dashboard) | Fund wallet via gift card or payment |

---

### Phase 5 — User Dashboard Refactor

This is the most important phase for user satisfaction.

#### 5.1 Orders Tab
- Show order status with progress steps (Pending → Paid → Fulfilled → Completed)
- On each order item, show the **fulfillment result**:
  - Pin Code (copyable with one-click)
  - Card Number (copyable)
  - QR Code (rendered as image)
  - Transaction ID
  - Failed status with error message and support contact

#### 5.2 Invoices Tab
- List all user invoices
- Download PDF button per invoice
- View invoice details inline

#### 5.3 Wishlist Tab
- Grid of wishlisted products
- Remove from wishlist
- "Buy Now" quick action

#### 5.4 Wallet Tab
- Show current wallet balance
- Topup via Gift Card code entry
- Topup via payment gateway
- Transaction history (credits and debits)

#### 5.5 Referral Tab
- Show unique referral link
- Copy to clipboard button
- Show referred users count and earned rewards
- Referral earnings history

#### 5.6 Profile / Settings Tab
- Update name, email, phone
- Change password
- Notification preferences

---

### Phase 6 — Package Provider Integration Tightening

#### 6.1 Recipient Field Per Domain
- Storefront: On product detail, show the right input label based on `product->meta['domain']`:
  - `airtime` → "Phone Number to Top-Up"
  - `utility` → "Meter/Account Number"
  - `giftcards` → "Recipient Email"
  - `esim` → "Device QR Install Instructions (auto)"
- Validate format per domain (phone regex for airtime, email for giftcards)

#### 6.2 Fulfillment Result Display Per Domain
- `airtime`: "Top-up Successful — $X sent to +234XXXXXXXX"
- `giftcards`: Show card number + pin in styled card UI with copy buttons
- `esim`: Show QR code image for scanning + PDF download
- `utility`: "Payment confirmed — Reference: XXXXXX"

#### 6.3 Provider Failover Visibility
- In admin fulfillment log, show which provider fulfilled the order (not just first attempted)
- Show why each failed provider was skipped

#### 6.4 Scheduled Catalog Sync
- Add `app/Console/Kernel.php` schedule: run `store:sync-catalog` daily at 3am
- Add "Last synced at" display on admin dashboard
- Add "Manual Sync" button on DigitalProductResource index page

#### 6.5 Provider Balance Monitoring
- Add `App\Console\Commands\CheckProviderBalances` command
- Send admin notification if any provider balance drops below configurable threshold
- Show provider balance widget on admin dashboard

---

### Phase 7 — Ecommerce Features Unlock

#### 7.1 Coupon System
- Enable `useCoupon(true)` in plugin
- Add coupon input to storefront checkout
- Validate and apply discount via `CouponsServices` class from the package
- Show saved amount in cart summary

#### 7.2 Gift Card System
- Enable `useGiftCard(true)` in plugin
- Two distinct use cases:
  1. **Selling gift cards**: Products of type `giftcards` domain — fulfilled by providers
  2. **Using Aeen Gift Cards**: Internal vouchers that credit user wallet
- Generate Aeen-branded gift cards in admin
- Apply gift card at checkout to deduct from total

#### 7.3 Referral System
- Enable `useReferralCode(true)` in plugin
- Auto-assign referral code to each registered user
- Track referral conversions via middleware
- Reward referrer with wallet credit on successful purchase

#### 7.4 Wallet Payments
- Allow "Pay with Wallet" at checkout
- Deduct `wallet_balance` from user when order is placed
- Immediately trigger `FulfillDigitalOrder` (no payment gateway needed)
- Refund to wallet on fulfillment failure

#### 7.5 Product Reviews
- Enable review submission on product detail page
- Show aggregate rating on product cards
- Moderate reviews in admin (approve/reject)

---

## 4. Priority Order

| Priority | Phase | Reason |
|---|---|---|
| 🔴 **P0** | Phase 1 — Fix Critical Bugs | Users paying but not receiving product |
| 🔴 **P0** | Phase 5.1 — Fulfillment Result UI | Same — delivery UI is completely missing |
| 🟠 **P1** | Phase 3 — DB Migrations | Unlocks all other features |
| 🟠 **P1** | Phase 2.1 — Re-enable Admin Features | Unlocks coupons, gift cards, referrals |
| 🟡 **P2** | Phase 4 — Storefront Refactor | Improves conversion rate |
| 🟡 **P2** | Phase 6 — Provider Integration | Better UX per product type |
| 🟢 **P3** | Phase 7 — Full Feature Unlock | Nice-to-have advanced features |
| 🟢 **P3** | Phase 2.2-2.4 — Admin Enhancements | Internal tooling improvements |

---

## 5. File Index (What to Create / Modify)

### New Files
- `app/Livewire/Storefront/Wishlist.php`
- `app/Livewire/Storefront/ProductCompare.php`
- `app/Livewire/Storefront/OrderTracking.php`
- `app/Livewire/Storefront/WalletTopup.php`
- `app/Filament/Resources/FulfillmentLogResource.php`
- `app/Filament/Widgets/ProviderBalanceWidget.php`
- `app/Filament/Widgets/SalesByProviderWidget.php`
- `app/Console/Commands/CheckProviderBalances.php`
- `app/Models/Wishlist.php`
- `app/Models/SearchHistory.php`
- `database/migrations/XXXX_add_wallet_fields_to_users.php`
- `database/migrations/XXXX_create_wishlists_table.php`
- `database/migrations/XXXX_create_search_histories_table.php`
- All corresponding Blade views

### Files to Modify
- `app/Jobs/FulfillDigitalOrder.php` — fix DTO field mismatch, fix recipient per item
- `app/Providers/Filament/AdminPanelProvider.php` — re-enable all plugin features
- `app/Livewire/Storefront/Checkout.php` — coupon, wallet, gift card support
- `app/Livewire/Storefront/ProductDetail.php` — variants, wishlist, reviews
- `app/Livewire/Storefront/ProductList.php` — search history, filters
- `app/Livewire/Storefront/Cart.php` — DB persistence, coupon field
- `app/Livewire/Storefront/UserDashboard.php` — fulfillment results, invoices, wallet, referral tabs
- `app/Models/User.php` — phone, wallet, referral fields
- `app/Filament/Resources/DigitalProductResource.php` — provider tabs, sync action, fulfillment log
- `routes/web.php` — new routes for wishlist, compare, tracking
