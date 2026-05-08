# Digital Products vs Digital Services Guide

## What's the Difference?

### Digital Services (API-Fetched)
- **Source**: Fetched from external providers via the `aeen_package` API drivers
- **Examples**: Airtime top-ups, eSIM plans, utility bill payments, third-party gift cards
- **Management**: Synced automatically via "Sync Catalog" button
- **Domains**: `airtime`, `giftcards`, `esim`, `utility`
- **Fulfillment**: Handled by `OrderFulfiller` → calls external APIs

### Digital Products (Manually Created)
- **Source**: Created manually by admins in the Digital Products resource
- **Examples**: Ebooks, PDFs, internal Aeen gift cards, downloadable templates
- **Management**: Created one-by-one via "Create" button
- **Domain**: `aeen_giftcard` (for internal gift cards) or custom
- **Fulfillment**: Internal (generates gift card codes) or file downloads

## Company & Branch Usage

**Company** = Your business entity or region (e.g., "Aeen USA", "Aeen Nigeria")
**Branch** = Physical location or department (e.g., "Lagos Office", "Online Store")

These are used for:
- Multi-location businesses tracking which branch sold what
- Regional pricing/availability
- Inventory management per location
- Reporting and analytics

**For a single online store**: Create one Company ("Aeen Digital") and one Branch ("Online Store"), then use them for all products.

## How to Create Product Categories

Categories are managed via the **TomatoPHP CMS plugin**, not in the product form.

**To create a category:**
1. Go to **CMS → Categories** in the admin sidebar
2. Click "Create"
3. Set:
   - **For**: `product`
   - **Type**: `category`
   - **Name**: Your category name (e.g., "Ebooks", "Gift Cards")
   - **Slug**: Auto-generated from name
4. Save

The category will now appear in the product form's "Categorization" tab.

## Recommended Workflow

### For API-Fetched Digital Services:
1. Go to **Settings → Digital Services**
2. Enable the providers you want (esimaccess, reloadly, etc.)
3. Click "Sync Catalog" (or sync individual providers)
4. Products are auto-created with correct metadata
5. Edit if needed (pricing, descriptions, images)

### For Manual Digital Products:
1. Go to **Shop → Digital Products → Create**
2. Fill in:
   - **Details tab**: Name, price, description
   - **Categorization tab**: Select category, upload image
   - **Company & Region tab**: Select your company/branch
   - **For internal gift cards**: Set domain to `aeen_giftcard` in the meta
3. Save

## What Each Tab Does

- **Details**: Basic product info (name, price, SKU)
- **Digital Service**: Shows which API providers can fulfill this product (read-only for synced products)
- **Categorization**: Category, images, rich descriptions
- **Company & Region**: Multi-location tracking
- **Digital Delivery**: Domain configuration (only for manual products)
- **Inventory & Variants**: Product options (e.g., $10/$25/$50 gift cards)
- **Media Gallery**: Additional product images
