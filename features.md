# Filament Ecommerce Features

### Multi Company / Branches Management
- **Uses**: Manage multiple business entities or physical locations within a single dashboard.
- **Use Case**: A digital service provider operating in both Nigeria and Egypt can manage separate balances and inventories for each region.

### Product Management
- **Uses**: Create, edit, and organize digital and physical products.
- **Use Case**: Adding a new "MTN Data Bundle" with specific pricing and provider details.

### Product Table Group By Type
- **Uses**: Filter and view products based on whether they are digital, physical, or virtual.
- **Use Case**: Admin quickly switching to "Digital" view to manage API-based airtime services.

### Product Multi Variants
- **Uses**: Define different versions of the same product (e.g., amount, region).
- **Use Case**: An "iTunes Gift Card" product with $10, $20, and $50 variants.

### Product Multi Images
- **Uses**: Upload and display multiple gallery images for a product.
- **Use Case**: Showing the front and back design of a gaming voucher.

### Product Multi Languages Content
- **Uses**: Provide localized names and descriptions for international customers.
- **Use Case**: Displaying product details in both English and Arabic for the Middle Eastern market.

### Shipping Vendor Management
- **Uses**: Configure third-party logistics and shipping companies.
- **Use Case**: Setting up DHL or local couriers for physical delivery (if applicable).

### Order Management
- **Uses**: Track the lifecycle of a customer purchase from pending to completed.
- **Use Case**: Reviewing a list of today's sales to ensure all digital fulfillments were successful.

### Order Logs
- **Uses**: Audit trail of every action taken on an order.
- **Use Case**: Checking who changed an order status from "Pending" to "Paid" for troubleshooting.

### Order Change Status Action
- **Uses**: Manually move an order through various stages (e.g., Processing, Refunded).
- **Use Case**: Manually marking an order as "Paid" after receiving an offline bank transfer.

### Order Table Group By Status
- **Uses**: Visual organization of orders based on their current state.
- **Use Case**: A support agent focusing exclusively on "Failed" orders to provide manual assistance.

### Order Receipt Print
- **Uses**: Generate a printable thermal or standard receipt for the customer.
- **Use Case**: Providing a physical proof of purchase at a kiosk location.

### Order Table Summary
- **Uses**: High-level statistical view of total sales and order counts in the table footer.
- **Use Case**: Quickly checking the total revenue generated from the current filtered view of orders.

### Order Settings
- **Uses**: Global configuration for order prefixes, numbering, and default states.
- **Use Case**: Changing the order ID prefix from "ORD-" to "AEEN-".

### Order Export
- **Uses**: Export order data to Excel or CSV for external accounting.
- **Use Case**: Sending monthly sales data to the finance department.

### Order Import
- **Uses**: Bulk upload orders from external systems.
- **Use Case**: Migrating order history from an old legacy platform to Aeen.

### Order Charts Widgets
- **Uses**: Visual dashboard widgets showing sales trends and performance.
- **Use Case**: Viewing a "Sales over the last 30 days" graph on the admin dashboard.

### Coupon Management
- **Uses**: Create discount codes for promotional campaigns.
- **Use Case**: Offering a "WELCOME10" code for 10% off the first purchase.

### Gift Card Management
- **Uses**: Issue digital vouchers that customers can use as balance.
- **Use Case**: Selling a $50 Aeen Gift Card that can be redeemed for any service on the site.

### Referral Management
- **Uses**: Track and reward users for inviting others.
- **Use Case**: Giving a user $1 in wallet credit for every friend who makes a purchase.

### Coupons Service Class
- **Uses**: Programmatic way to apply, validate, and calculate coupon discounts.
- **Use Case**: Using the facade in a custom checkout API to verify if a coupon is valid.

### Add Discount To Order Using Coupon
- **Uses**: Logic to deduct values from the total based on applied coupons.
- **Use Case**: Automatically recalculating the order total when a customer types a valid code.

### Product Variants On Order
- **Uses**: Specific tracking of which variant was purchased within an order.
- **Use Case**: Knowing exactly which denomination of "Steam Card" was bought ($20 vs $50).

### Gift Card Services
- **Uses**: Backend logic for generating, validating, and consuming gift cards.
- **Use Case**: A background job that creates 100 unique gift card codes for a corporate client.

### Gift Card Apply To Account Wallet
- **Uses**: Functionality to turn a gift card code into actual wallet balance.
- **Use Case**: A user enters a code on their dashboard, and their balance instantly increases.

### Pay Order With Wallet
- **Uses**: Using internal account balance as a checkout payment method.
- **Use Case**: A regular customer using their pre-funded wallet to buy airtime instantly.

### Pay Order With Gift Card
- **Uses**: Direct redemption of a gift card during the checkout flow.
- **Use Case**: A customer paying for their entire cart by entering a gift card code at the final step.

### Referral Code Services
- **Uses**: Core logic for generating unique referral links for users.
- **Use Case**: Creating a custom link for an influencer to track their signups.

### Referral Code Middleware Counter
- **Uses**: Automatically track visits and clicks on referral links.
- **Use Case**: Counting how many times a specific referral link was clicked before a purchase happened.

### Order PDF Export
- **Uses**: Generate professional PDF invoices for customers.
- **Use Case**: A customer downloading a formal invoice for their business expenses.

### Order Facade Methods
- **Uses**: Easy-to-use developer helpers for order-related operations.
- **Use Case**: `Order::createOrder($data)` being called from a mobile app API.

### Order Tracking Page
- **Uses**: Public or customer-facing page to check the progress of an order.
- **Use Case**: A customer entering their Order ID to see if their digital code has been delivered.

### Product Import
- **Uses**: Bulk upload products from CSV or Excel.
- **Use Case**: Uploading 1,000 gaming pins at once from a supplier's spreadsheet.

### Product Export
- **Uses**: Download catalog data for backup or bulk editing.
- **Use Case**: Exporting the catalog to update all prices in Excel and re-importing.

### Product Clone
- **Uses**: Quickly duplicate an existing product to create a similar one.
- **Use Case**: Creating "MTN 1GB" by cloning "MTN 500MB" and changing just the price and name.

### Cart Manager
- **Uses**: Logic to handle adding, removing, and updating items in the session.
- **Use Case**: Ensuring the user's selected items persist as they browse the store.

### Comparison Between Products
- **Uses**: UI and logic to compare specs/prices of multiple items side-by-side.
- **Use Case**: A user comparing two different VPN subscription plans.

### Wishlist Manager
- **Uses**: Allow users to save products for later purchase.
- **Use Case**: A gamer saving a "PSN $100" card to buy when they get their salary.

### Product Download for Digital Products
- **Uses**: Secure delivery of digital files or codes after purchase.
- **Use Case**: Providing a clickable link to download an E-book or revealing a license key.

### Search History Manager
- **Uses**: Track and display recent searches to the user.
- **Use Case**: Showing "Previous Searches: PUBG Mobile, Free Fire" to the user.

### Filament CMS Page Builder Integration
- **Uses**: Create custom landing pages using the storefront product data.
- **Use Case**: Building a "Flash Sale" page using a drag-and-drop builder.

### Filament CMS Themes Integration
- **Uses**: Easily switch the visual look and feel of the storefront.
- **Use Case**: Applying a "Dark Mode" or "Holiday" theme to the entire site.

### Product Service Class
- **Uses**: Centralized backend logic for all product-related queries and actions.
- **Use Case**: Fetching "Featured Products" for the homepage using a single method call.

### Ecommerce Service Class
- **Uses**: Main hub for global ecommerce settings and utility methods.
- **Use Case**: Accessing the store's currency settings or tax rules.

### Ecommerce APIs
- **Uses**: Full REST API support for building mobile apps or external integrations.
- **Use Case**: Connecting a React Native mobile app to the Aeen Store backend.