CREATE TABLE IF NOT EXISTS "migrations"(
  "id" integer primary key autoincrement not null,
  "migration" varchar not null,
  "batch" integer not null
);
CREATE TABLE IF NOT EXISTS "password_reset_tokens"(
  "email" varchar not null,
  "token" varchar not null,
  "created_at" datetime,
  primary key("email")
);
CREATE TABLE IF NOT EXISTS "sessions"(
  "id" varchar not null,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text not null,
  "last_activity" integer not null,
  primary key("id")
);
CREATE INDEX "sessions_user_id_index" on "sessions"("user_id");
CREATE INDEX "sessions_last_activity_index" on "sessions"("last_activity");
CREATE TABLE IF NOT EXISTS "cache"(
  "key" varchar not null,
  "value" text not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE INDEX "cache_expiration_index" on "cache"("expiration");
CREATE TABLE IF NOT EXISTS "cache_locks"(
  "key" varchar not null,
  "owner" varchar not null,
  "expiration" integer not null,
  primary key("key")
);
CREATE INDEX "cache_locks_expiration_index" on "cache_locks"("expiration");
CREATE TABLE IF NOT EXISTS "jobs"(
  "id" integer primary key autoincrement not null,
  "queue" varchar not null,
  "payload" text not null,
  "attempts" integer not null,
  "reserved_at" integer,
  "available_at" integer not null,
  "created_at" integer not null
);
CREATE INDEX "jobs_queue_index" on "jobs"("queue");
CREATE TABLE IF NOT EXISTS "job_batches"(
  "id" varchar not null,
  "name" varchar not null,
  "total_jobs" integer not null,
  "pending_jobs" integer not null,
  "failed_jobs" integer not null,
  "failed_job_ids" text not null,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer not null,
  "finished_at" integer,
  primary key("id")
);
CREATE TABLE IF NOT EXISTS "failed_jobs"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "connection" text not null,
  "queue" text not null,
  "payload" text not null,
  "exception" text not null,
  "failed_at" datetime not null default CURRENT_TIMESTAMP
);
CREATE UNIQUE INDEX "failed_jobs_uuid_unique" on "failed_jobs"("uuid");
CREATE TABLE IF NOT EXISTS "countries"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "code" varchar not null,
  "phone" varchar not null,
  "created_at" datetime,
  "updated_at" datetime,
  "translations" text,
  "timezones" text,
  "numeric_code" varchar,
  "iso3" varchar,
  "nationality" varchar,
  "capital" varchar,
  "tld" varchar,
  "native" varchar,
  "region" varchar,
  "currency" varchar,
  "currency_name" varchar,
  "currency_symbol" varchar,
  "wikiDataId" varchar,
  "lat" numeric,
  "lng" numeric,
  "emoji" varchar,
  "emojiU" varchar,
  "flag" tinyint(1) default '0',
  "is_activated" tinyint(1) default '1'
);
CREATE UNIQUE INDEX "countries_name_unique" on "countries"("name");
CREATE UNIQUE INDEX "countries_code_unique" on "countries"("code");
CREATE TABLE IF NOT EXISTS "currencies"(
  "id" integer primary key autoincrement not null,
  "arabic" varchar,
  "name" varchar not null,
  "iso" varchar not null,
  "created_at" datetime,
  "updated_at" datetime,
  "exchange_rate" double,
  "symbol" varchar,
  "translations" text,
  "is_activated" tinyint(1) default '1'
);
CREATE TABLE IF NOT EXISTS "languages"(
  "id" integer primary key autoincrement not null,
  "iso" varchar not null,
  "name" varchar not null,
  "arabic" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "translations" text,
  "is_activated" tinyint(1) default '1'
);
CREATE UNIQUE INDEX "languages_iso_unique" on "languages"("iso");
CREATE INDEX "countries_name_index" on "countries"("name");
CREATE TABLE IF NOT EXISTS "cities"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "country_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  "translations" text,
  "timezone" varchar,
  "lat" numeric,
  "lng" numeric,
  "is_activated" tinyint(1) default '1',
  foreign key("country_id") references "countries"("id") on delete cascade
);
CREATE INDEX "cities_name_index" on "cities"("name");
CREATE TABLE IF NOT EXISTS "areas"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "city_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  "translations" text,
  "is_activated" tinyint(1) default '1',
  foreign key("city_id") references "cities"("id") on delete cascade
);
CREATE INDEX "areas_name_index" on "areas"("name");
CREATE INDEX "currencies_name_index" on "currencies"("name");
CREATE INDEX "languages_name_index" on "languages"("name");
CREATE TABLE IF NOT EXISTS "locations"(
  "id" integer primary key autoincrement not null,
  "model_type" varchar,
  "model_id" integer,
  "street" varchar not null,
  "area_id" integer,
  "city_id" integer,
  "country_id" integer,
  "home_number" integer,
  "flat_number" integer,
  "floor_number" integer,
  "mark" varchar,
  "map_url" text,
  "note" varchar,
  "lat" varchar,
  "lng" varchar,
  "zip" varchar,
  "is_main" tinyint(1) default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("area_id") references "areas"("id") on delete cascade,
  foreign key("city_id") references "cities"("id") on delete cascade,
  foreign key("country_id") references "countries"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "categories"(
  "id" integer primary key autoincrement not null,
  "parent_id" integer,
  "for" varchar default 'posts',
  "type" varchar default 'category',
  "name" text not null,
  "slug" varchar not null,
  "description" text,
  "icon" varchar,
  "color" varchar,
  "is_active" tinyint(1) default '1',
  "show_in_menu" tinyint(1) default '0',
  "created_at" datetime,
  "updated_at" datetime,
  "deleted_at" datetime,
  foreign key("parent_id") references "categories"("id") on delete cascade
);
CREATE UNIQUE INDEX "categories_slug_unique" on "categories"("slug");
CREATE TABLE IF NOT EXISTS "categories_metas"(
  "id" integer primary key autoincrement not null,
  "model_id" integer,
  "model_type" varchar,
  "category_id" integer not null,
  "key" varchar not null,
  "value" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("category_id") references "categories"("id") on delete cascade
);
CREATE INDEX "categories_metas_key_index" on "categories_metas"("key");
CREATE TABLE IF NOT EXISTS "posts"(
  "id" integer primary key autoincrement not null,
  "author_id" integer,
  "author_type" varchar,
  "type" varchar default 'post',
  "title" text not null,
  "slug" varchar not null,
  "short_description" text,
  "keywords" text,
  "body" text,
  "is_published" tinyint(1) not null default '0',
  "is_trend" tinyint(1) not null default '0',
  "published_at" datetime,
  "likes" double not null default '0',
  "views" double not null default '0',
  "meta_url" varchar,
  "meta" text,
  "meta_redirect" text,
  "created_at" datetime,
  "updated_at" datetime,
  "deleted_at" datetime
);
CREATE UNIQUE INDEX "posts_slug_unique" on "posts"("slug");
CREATE TABLE IF NOT EXISTS "post_metas"(
  "id" integer primary key autoincrement not null,
  "model_id" integer,
  "model_type" varchar,
  "post_id" integer not null,
  "key" varchar not null,
  "value" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("post_id") references "posts"("id") on delete cascade
);
CREATE INDEX "post_metas_key_index" on "post_metas"("key");
CREATE TABLE IF NOT EXISTS "posts_has_tags"(
  "post_id" integer not null,
  "tag_id" integer not null,
  foreign key("post_id") references "posts"("id") on delete cascade,
  foreign key("tag_id") references "categories"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "posts_has_category"(
  "post_id" integer not null,
  "category_id" integer not null,
  foreign key("post_id") references "posts"("id") on delete cascade,
  foreign key("category_id") references "categories"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "types"(
  "id" integer primary key autoincrement not null,
  "parent_id" integer,
  "model_type" varchar,
  "model_id" integer,
  "for" varchar default 'posts',
  "type" varchar default 'category',
  "name" varchar not null,
  "key" varchar not null,
  "description" text,
  "color" varchar,
  "icon" varchar,
  "is_activated" tinyint(1) default '1',
  "created_at" datetime,
  "updated_at" datetime,
  "order" integer not null default '0',
  foreign key("parent_id") references "types"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "types_metas"(
  "id" integer primary key autoincrement not null,
  "model_id" integer,
  "model_type" varchar,
  "type_id" integer not null,
  "key" varchar not null,
  "value" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("type_id") references "types"("id") on delete cascade
);
CREATE INDEX "types_metas_key_index" on "types_metas"("key");
CREATE TABLE IF NOT EXISTS "accounts"(
  "id" integer primary key autoincrement not null,
  "type" varchar default 'account',
  "parent_id" integer,
  "name" varchar,
  "username" varchar not null,
  "email" varchar,
  "phone" varchar,
  "loginBy" varchar default 'email',
  "address" text,
  "lang" varchar,
  "password" varchar,
  "otp_code" varchar,
  "otp_activated_at" datetime,
  "last_login" datetime,
  "agent" text,
  "host" varchar,
  "is_login" tinyint(1) default '0',
  "is_active" tinyint(1) not null default '0',
  "is_notification_active" tinyint(1) not null default '1',
  "deleted_at" datetime,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "accounts_username_unique" on "accounts"("username");
CREATE TABLE IF NOT EXISTS "accounts_metas"(
  "id" integer primary key autoincrement not null,
  "model_id" integer,
  "model_type" varchar,
  "account_id" integer not null,
  "key" varchar not null,
  "value" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("account_id") references "accounts"("id") on delete cascade
);
CREATE INDEX "accounts_metas_key_index" on "accounts_metas"("key");
CREATE TABLE IF NOT EXISTS "contacts"(
  "id" integer primary key autoincrement not null,
  "type" varchar default 'contact',
  "status" varchar default 'pending',
  "name" varchar not null,
  "email" varchar,
  "phone" varchar,
  "subject" varchar not null,
  "message" text not null,
  "active" tinyint(1) default '1',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE INDEX "contacts_name_index" on "contacts"("name");
CREATE TABLE IF NOT EXISTS "contacts_metas"(
  "id" integer primary key autoincrement not null,
  "model_id" integer,
  "model_type" varchar,
  "contact_id" integer not null,
  "key" varchar not null,
  "value" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("contact_id") references "contacts"("id") on delete cascade
);
CREATE INDEX "contacts_metas_key_index" on "contacts_metas"("key");
CREATE TABLE IF NOT EXISTS "typables"(
  "type_id" integer not null,
  "typables_id" integer not null,
  "typables_type" varchar not null,
  foreign key("type_id") references "types"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "comments"(
  "id" integer primary key autoincrement not null,
  "parent_id" integer,
  "user_id" integer not null,
  "user_type" varchar not null,
  "content_id" integer not null,
  "content_type" varchar not null,
  "comment" text not null,
  "rate" float default '0',
  "is_active" tinyint(1) default '1',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "product_metas"(
  "id" integer primary key autoincrement not null,
  "product_id" integer not null,
  "key" varchar not null,
  "value" text,
  "model_id" integer,
  "model_type" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("product_id") references "products"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "product_reviews"(
  "id" integer primary key autoincrement not null,
  "product_id" integer not null,
  "account_id" integer not null,
  "rate" double not null default '0',
  "review" text,
  "is_activated" tinyint(1) default '1',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("product_id") references "products"("id") on delete cascade,
  foreign key("account_id") references "accounts"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "product_has_tags"(
  "product_id" integer not null,
  "tag_id" integer not null,
  foreign key("product_id") references "products"("id") on delete cascade,
  foreign key("tag_id") references "categories"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "product_has_collection"(
  "product_id" integer not null,
  "collection_id" integer not null,
  foreign key("product_id") references "products"("id") on delete cascade,
  foreign key("collection_id") references "products"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "product_has_categories"(
  "category_id" integer not null,
  "product_id" integer not null,
  foreign key("category_id") references "categories"("id") on delete cascade,
  foreign key("product_id") references "products"("id")
);
CREATE TABLE IF NOT EXISTS "carts"(
  "id" integer primary key autoincrement not null,
  "account_id" integer,
  "product_id" integer,
  "session_id" varchar,
  "item" varchar not null,
  "price" double not null default '0',
  "discount" double default '0',
  "vat" double default '0',
  "qty" double default '0',
  "total" double default '0',
  "note" text,
  "options" text,
  "is_active" tinyint(1) default '1',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("account_id") references "accounts"("id") on delete cascade,
  foreign key("product_id") references "products"("id")
);
CREATE INDEX "carts_item_index" on "carts"("item");
CREATE TABLE IF NOT EXISTS "searches"(
  "id" integer primary key autoincrement not null,
  "search" varchar not null,
  "count" integer default '0',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "searches_search_unique" on "searches"("search");
CREATE TABLE IF NOT EXISTS "wishlists"(
  "id" integer primary key autoincrement not null,
  "account_id" integer not null,
  "product_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("account_id") references "accounts"("id") on delete cascade,
  foreign key("product_id") references "products"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "comparisons"(
  "id" integer primary key autoincrement not null,
  "user_id" integer,
  "user_type" varchar,
  "product_id" integer not null,
  "compare_with" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("product_id") references "products"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "downloads"(
  "id" integer primary key autoincrement not null,
  "account_id" integer not null,
  "product_id" integer not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("account_id") references "accounts"("id") on delete cascade,
  foreign key("product_id") references "products"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "coupons"(
  "id" integer primary key autoincrement not null,
  "code" varchar not null,
  "type" varchar default 'discount_coupon',
  "amount" double not null default '0',
  "is_limited" tinyint(1) default '0',
  "end_at" date,
  "use_limit" integer default '0',
  "use_limit_by_user" integer default '0',
  "order_total_limit" integer default '0',
  "is_activated" tinyint(1) default '1',
  "is_marketing" tinyint(1) default '0',
  "marketer_name" varchar,
  "marketer_type" varchar,
  "marketer_amount" double,
  "marketer_amount_max" double,
  "marketer_show_amount_max" tinyint(1) default '0',
  "marketer_hide_total_sales" tinyint(1) default '0',
  "is_used" double default '0',
  "apply_to" text,
  "except" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "coupons_code_unique" on "coupons"("code");
CREATE TABLE IF NOT EXISTS "companies"(
  "id" integer primary key autoincrement not null,
  "country_id" integer,
  "name" varchar not null,
  "ceo" varchar,
  "address" varchar,
  "city" varchar,
  "zip" varchar,
  "registration_number" varchar,
  "tax_number" varchar,
  "email" varchar,
  "phone" varchar,
  "website" varchar,
  "notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("country_id") references "countries"("id")
);
CREATE TABLE IF NOT EXISTS "gift_cards"(
  "id" integer primary key autoincrement not null,
  "account_id" integer,
  "name" varchar not null,
  "code" varchar not null,
  "balance" double default '0',
  "currency" varchar default 'USD',
  "is_activated" tinyint(1) default '0',
  "is_expired" tinyint(1) default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("account_id") references "accounts"("id") on delete cascade
);
CREATE UNIQUE INDEX "gift_cards_code_unique" on "gift_cards"("code");
CREATE TABLE IF NOT EXISTS "referral_codes"(
  "id" integer primary key autoincrement not null,
  "account_id" integer,
  "name" varchar not null,
  "code" varchar not null,
  "counter" double default '0',
  "is_activated" tinyint(1) default '0',
  "is_public" tinyint(1) default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("account_id") references "accounts"("id") on delete cascade
);
CREATE UNIQUE INDEX "referral_codes_code_unique" on "referral_codes"("code");
CREATE TABLE IF NOT EXISTS "branches"(
  "id" integer primary key autoincrement not null,
  "company_id" integer not null,
  "name" varchar not null,
  "phone" varchar,
  "branch_number" integer default '1',
  "address" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("company_id") references "companies"("id")
);
CREATE UNIQUE INDEX "branches_name_unique" on "branches"("name");
CREATE TABLE IF NOT EXISTS "shipping_vendors"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "contact_person" varchar,
  "delivery_estimation" varchar,
  "phone" varchar,
  "address" varchar,
  "price" double default '0',
  "is_activated" tinyint(1) default '0',
  "integration" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "deliveries"(
  "id" integer primary key autoincrement not null,
  "shipping_vendor_id" integer,
  "name" varchar not null,
  "phone" varchar not null,
  "address" varchar,
  "is_activated" tinyint(1) default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("shipping_vendor_id") references "shipping_vendors"("id") on delete cascade
);
CREATE UNIQUE INDEX "deliveries_phone_unique" on "deliveries"("phone");
CREATE TABLE IF NOT EXISTS "shipping_prices"(
  "id" integer primary key autoincrement not null,
  "shipping_vendor_id" integer,
  "delivery_id" integer,
  "type" varchar default 'delivery',
  "country_id" integer,
  "city_id" integer,
  "area_id" integer,
  "price" double default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("shipping_vendor_id") references "shipping_vendors"("id") on delete cascade,
  foreign key("delivery_id") references "deliveries"("id") on delete cascade,
  foreign key("country_id") references "countries"("id") on delete cascade,
  foreign key("city_id") references "cities"("id") on delete cascade,
  foreign key("area_id") references "areas"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "order_logs"(
  "id" integer primary key autoincrement not null,
  "user_id" integer,
  "order_id" integer not null,
  "status" varchar default 'pending',
  "note" text not null,
  "is_closed" tinyint(1) default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("order_id") references "orders"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "order_metas"(
  "id" integer primary key autoincrement not null,
  "order_id" integer not null,
  "key" varchar not null,
  "value" text,
  "type" varchar default 'text',
  "group" varchar default 'general',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("order_id") references "orders"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "invoices"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "for_type" varchar not null,
  "for_id" integer not null,
  "from_type" varchar not null,
  "from_id" integer not null,
  "user_id" integer not null,
  "branch_id" integer,
  "category_id" integer,
  "name" varchar not null,
  "phone" varchar,
  "address" varchar,
  "type" varchar default 'push',
  "status" varchar default 'pending',
  "total" double not null default '0',
  "discount" double not null default '0',
  "shipping" double not null default '0',
  "vat" double not null default '0',
  "paid" double not null default '0',
  "date" date,
  "due_date" date,
  "is_activated" tinyint(1) default '0',
  "is_offer" tinyint(1) default '0',
  "insert_in_to_inventory" tinyint(1) default '0',
  "send_email" tinyint(1) default '0',
  "currency_id" integer,
  "is_bank_transfer" tinyint(1) default '0',
  "bank_account" varchar,
  "bank_account_owner" varchar,
  "bank_iban" varchar,
  "bank_swift" varchar,
  "bank_address" varchar,
  "bank_branch" varchar,
  "bank_name" varchar,
  "bank_city" varchar,
  "bank_country" varchar,
  "notes" text,
  "created_at" datetime,
  "updated_at" datetime,
  "deleted_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("category_id") references "types"("id") on delete cascade,
  foreign key("currency_id") references "currencies"("id")
);
CREATE INDEX "invoices_for_type_for_id_index" on "invoices"(
  "for_type",
  "for_id"
);
CREATE INDEX "invoices_from_type_from_id_index" on "invoices"(
  "from_type",
  "from_id"
);
CREATE UNIQUE INDEX "invoices_uuid_unique" on "invoices"("uuid");
CREATE TABLE IF NOT EXISTS "invoices_items"(
  "id" integer primary key autoincrement not null,
  "type" varchar default 'item',
  "invoice_id" integer not null,
  "item_type" varchar,
  "item_id" integer,
  "item" varchar,
  "description" varchar,
  "note" varchar,
  "qty" double default '1',
  "price" double not null default '0',
  "discount" double not null default '0',
  "vat" double not null default '0',
  "total" double not null default '0',
  "returned_qty" double not null default '0',
  "returned" double not null default '0',
  "is_free" tinyint(1) default '0',
  "is_returned" tinyint(1) default '0',
  "options" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("invoice_id") references "invoices"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "invoice_metas"(
  "id" integer primary key autoincrement not null,
  "invoice_id" integer not null,
  "key" varchar not null,
  "value" text,
  "type" varchar default 'text',
  "group" varchar default 'general',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("invoice_id") references "invoices"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "invoice_logs"(
  "id" integer primary key autoincrement not null,
  "invoice_id" integer not null,
  "type" varchar default 'info',
  "log" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("invoice_id") references "invoices"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "account_requests"(
  "id" integer primary key autoincrement not null,
  "account_id" integer not null,
  "user_id" integer,
  "type" varchar,
  "status" varchar default 'pending',
  "is_approved" tinyint(1) default '0',
  "is_approved_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("account_id") references "accounts"("id") on delete cascade,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "account_request_metas"(
  "id" integer primary key autoincrement not null,
  "user_id" integer,
  "model_id" integer,
  "model_type" varchar,
  "account_request_id" integer not null,
  "key" varchar not null,
  "value" text,
  "is_approved" tinyint(1) default '0',
  "is_approved_at" datetime,
  "is_rejected" tinyint(1) default '0',
  "is_rejected_at" datetime,
  "rejected_reason" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("account_request_id") references "account_requests"("id") on delete cascade
);
CREATE INDEX "account_request_metas_key_index" on "account_request_metas"(
  "key"
);
CREATE TABLE IF NOT EXISTS "settings"(
  "id" integer primary key autoincrement not null,
  "group" varchar not null,
  "name" varchar not null,
  "locked" tinyint(1) not null default '0',
  "payload" text not null,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "settings_group_name_unique" on "settings"(
  "group",
  "name"
);
CREATE TABLE IF NOT EXISTS "personal_access_tokens"(
  "id" integer primary key autoincrement not null,
  "tokenable_type" varchar not null,
  "tokenable_id" integer not null,
  "name" varchar not null,
  "token" varchar not null,
  "abilities" text,
  "last_used_at" datetime,
  "expires_at" datetime,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE INDEX "personal_access_tokens_tokenable_type_tokenable_id_index" on "personal_access_tokens"(
  "tokenable_type",
  "tokenable_id"
);
CREATE UNIQUE INDEX "personal_access_tokens_token_unique" on "personal_access_tokens"(
  "token"
);
CREATE TABLE IF NOT EXISTS "payment_gateways"(
  "id" integer primary key autoincrement not null,
  "name" text not null,
  "alias" varchar,
  "status" tinyint(1) not null default '1',
  "gateway_parameters" text,
  "supported_currencies" text,
  "crypto" tinyint(1) not null default '0',
  "configurations" text,
  "description" text,
  "sort_order" integer not null default '0',
  "created_at" datetime,
  "updated_at" datetime
);
CREATE TABLE IF NOT EXISTS "payments"(
  "id" integer primary key autoincrement not null,
  "model_id" integer,
  "model_type" varchar,
  "method_id" integer,
  "method_name" varchar,
  "method_code" varchar,
  "method_currency" varchar,
  "amount" numeric not null default '0',
  "charge" numeric not null default '0',
  "rate" numeric not null default '1',
  "final_amount" numeric not null default '0',
  "detail" text,
  "trx" varchar not null,
  "payment_try" varchar not null default '0',
  "status" integer not null default '0',
  "from_api" tinyint(1) not null default '0',
  "admin_feedback" varchar,
  "success_url" varchar,
  "failed_url" varchar,
  "customer" text,
  "shipping_info" text,
  "billing_info" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "payments_trx_unique" on "payments"("trx");
CREATE TABLE IF NOT EXISTS "payment_logs"(
  "id" integer primary key autoincrement not null,
  "user_id" integer,
  "payment_id" integer,
  "status" tinyint(1) default '0',
  "payload" text,
  "response" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("payment_id") references "payments"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "codes"(
  "id" integer primary key autoincrement not null,
  "product_id" integer not null,
  "code" varchar not null,
  "is_used" tinyint(1) not null default '0',
  "used_at" datetime,
  "expires_at" datetime,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("product_id") references "products"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "media"(
  "id" integer primary key autoincrement not null,
  "model_type" varchar not null,
  "model_id" integer not null,
  "uuid" varchar,
  "collection_name" varchar not null,
  "name" varchar not null,
  "file_name" varchar not null,
  "mime_type" varchar,
  "disk" varchar not null,
  "conversions_disk" varchar,
  "size" integer not null,
  "manipulations" text not null,
  "custom_properties" text not null,
  "generated_conversions" text not null,
  "responsive_images" text not null,
  "order_column" integer,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE INDEX "media_model_type_model_id_index" on "media"(
  "model_type",
  "model_id"
);
CREATE UNIQUE INDEX "media_uuid_unique" on "media"("uuid");
CREATE INDEX "media_order_column_index" on "media"("order_column");
CREATE TABLE IF NOT EXISTS "service_configurations"(
  "id" integer primary key autoincrement not null,
  "driver" varchar not null,
  "is_active" tinyint(1) not null default '1',
  "config_overrides" text,
  "created_at" datetime,
  "updated_at" datetime
);
CREATE UNIQUE INDEX "service_configurations_driver_unique" on "service_configurations"(
  "driver"
);
CREATE TABLE IF NOT EXISTS "orders"(
  "id" integer primary key autoincrement not null,
  "uuid" varchar not null,
  "type" varchar default('system'),
  "user_id" integer,
  "country_id" integer,
  "area_id" integer,
  "city_id" integer,
  "address_id" integer,
  "account_id" integer,
  "cashier_id" integer,
  "coupon_id" integer,
  "shipper_id" integer,
  "shipping_vendor_id" integer,
  "company_id" integer,
  "branch_id" integer,
  "name" varchar,
  "phone" varchar,
  "flat" varchar,
  "address" text,
  "source" varchar not null default('system'),
  "shipper_vendor" varchar,
  "total" double default('0'),
  "discount" double default('0'),
  "shipping" double default('0'),
  "vat" double default('0'),
  "status" varchar default('pending'),
  "is_approved" tinyint(1) default('0'),
  "is_closed" tinyint(1) default('0'),
  "is_on_table" tinyint(1) default('0'),
  "table" varchar,
  "notes" text,
  "has_returns" tinyint(1) default('0'),
  "return_total" double default('0'),
  "reason" varchar,
  "is_payed" tinyint(1) default('0'),
  "payment_method" varchar,
  "payment_vendor" varchar,
  "payment_vendor_id" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("branch_id") references branches("id") on delete cascade on update no action,
  foreign key("company_id") references companies("id") on delete cascade on update no action,
  foreign key("shipping_vendor_id") references shipping_vendors("id") on delete cascade on update no action,
  foreign key("shipper_id") references deliveries("id") on delete cascade on update no action,
  foreign key("coupon_id") references coupons("id") on delete cascade on update no action,
  foreign key("cashier_id") references users("id") on delete cascade on update no action,
  foreign key("account_id") references accounts("id") on delete cascade on update no action,
  foreign key("address_id") references locations("id") on delete cascade on update no action,
  foreign key("city_id") references cities("id") on delete cascade on update no action,
  foreign key("area_id") references areas("id") on delete cascade on update no action,
  foreign key("country_id") references countries("id") on delete cascade on update no action,
  foreign key("user_id") references users("id") on delete cascade on update no action
);
CREATE UNIQUE INDEX "orders_uuid_unique" on "orders"("uuid");
CREATE TABLE IF NOT EXISTS "orders_items"(
  "id" integer primary key autoincrement not null,
  "order_id" integer not null,
  "refund_id" integer,
  "warehouse_move_id" integer,
  "account_id" integer,
  "product_id" integer,
  "item" varchar,
  "price" double default('0'),
  "discount" double default('0'),
  "vat" double default('0'),
  "total" double default('0'),
  "returned" double default('0'),
  "qty" double default('1'),
  "returned_qty" double default('0'),
  "is_free" tinyint(1) default('0'),
  "is_returned" tinyint(1) default('0'),
  "options" text,
  "created_at" datetime,
  "updated_at" datetime,
  "code" varchar,
  foreign key("product_id") references products("id") on delete cascade on update no action,
  foreign key("account_id") references accounts("id") on delete cascade on update no action,
  foreign key("order_id") references orders("id") on delete cascade on update no action
);
CREATE TABLE IF NOT EXISTS "users"(
  "id" integer primary key autoincrement not null,
  "name" varchar not null,
  "email" varchar not null,
  "email_verified_at" datetime,
  "password" varchar not null,
  "remember_token" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  "is_active" tinyint(1) not null default('1'),
  "phone" varchar,
  "wallet_balance" numeric not null default '0',
  "referral_code" varchar,
  "referred_by" integer,
  foreign key("referred_by") references "users"("id") on delete set null
);
CREATE UNIQUE INDEX "users_email_unique" on "users"("email");
CREATE UNIQUE INDEX "users_referral_code_unique" on "users"("referral_code");
CREATE TABLE IF NOT EXISTS "search_histories"(
  "id" integer primary key autoincrement not null,
  "user_id" integer,
  "query" varchar not null,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete set null
);
CREATE TABLE IF NOT EXISTS "reviews"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "product_id" integer not null,
  "rating" integer not null,
  "comment" text,
  "is_approved" tinyint(1) not null default '0',
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade,
  foreign key("product_id") references "products"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "wallet_transactions"(
  "id" integer primary key autoincrement not null,
  "user_id" integer not null,
  "amount" numeric not null,
  "type" varchar not null,
  "description" varchar,
  "meta" text,
  "created_at" datetime,
  "updated_at" datetime,
  foreign key("user_id") references "users"("id") on delete cascade
);
CREATE TABLE IF NOT EXISTS "products"(
  "id" integer primary key autoincrement not null,
  "category_id" integer,
  "type" varchar default('product'),
  "name" text not null,
  "slug" varchar not null,
  "sku" varchar,
  "barcode" varchar,
  "about" text,
  "description" text,
  "keywords" text,
  "details" text,
  "price" double not null,
  "discount" double default('0'),
  "discount_to" datetime,
  "vat" double default('0'),
  "is_activated" tinyint(1) default('1'),
  "is_in_stock" tinyint(1) default('1'),
  "is_shipped" tinyint(1) default('0'),
  "is_trend" tinyint(1) default('0'),
  "has_options" tinyint(1) default('0'),
  "has_multi_price" tinyint(1) default('0'),
  "has_unlimited_stock" tinyint(1) default('0'),
  "has_max_cart" tinyint(1) default('0'),
  "min_cart" integer,
  "max_cart" integer,
  "has_stock_alert" tinyint(1) default('0'),
  "min_stock_alert" integer,
  "max_stock_alert" integer,
  "created_at" datetime,
  "updated_at" datetime,
  "provider_product_id" varchar,
  "meta" text,
  "company_id" integer,
  "branch_id" integer,
  foreign key("category_id") references categories("id") on delete cascade on update no action,
  foreign key("company_id") references "companies"("id") on delete cascade,
  foreign key("branch_id") references "branches"("id") on delete cascade
);
CREATE INDEX "products_provider_product_id_index" on "products"(
  "provider_product_id"
);
CREATE UNIQUE INDEX "products_slug_unique" on "products"("slug");

INSERT INTO migrations VALUES(1,'0001_01_01_000000_create_users_table',1);
INSERT INTO migrations VALUES(2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO migrations VALUES(3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO migrations VALUES(4,'2020_10_03_171807_create_countries_table',2);
INSERT INTO migrations VALUES(5,'2020_10_03_171841_create_cities_table',2);
INSERT INTO migrations VALUES(6,'2021_04_14_130712_create_areas_table',2);
INSERT INTO migrations VALUES(7,'2021_04_14_132553_create_currencies_table',2);
INSERT INTO migrations VALUES(8,'2021_04_14_141210_create_languages_table',2);
INSERT INTO migrations VALUES(9,'2021_04_14_141211_update_locations_tables',2);
INSERT INTO migrations VALUES(10,'2021_04_14_141222_create_locations_table',2);
INSERT INTO migrations VALUES(11,'2021_04_14_182305_fill_all_vars',2);
INSERT INTO migrations VALUES(12,'2021_11_23_130725_create_categories_table',2);
INSERT INTO migrations VALUES(13,'2021_11_23_130726_create_categories_metas_table',2);
INSERT INTO migrations VALUES(14,'2021_11_23_130847_create_posts_table',2);
INSERT INTO migrations VALUES(15,'2021_11_23_130848_create_post_metas_table',2);
INSERT INTO migrations VALUES(16,'2021_11_23_130849_create_posts_has_tags_table',2);
INSERT INTO migrations VALUES(17,'2021_11_23_130850_create_posts_has_category_table',2);
INSERT INTO migrations VALUES(18,'2022_09_11_223298_create_types_table',2);
INSERT INTO migrations VALUES(19,'2023_01_19_115146_create_forms_table',2);
INSERT INTO migrations VALUES(20,'2023_01_19_115147_create_form_options_table',2);
INSERT INTO migrations VALUES(21,'2023_01_19_115148_create_form_requests_table',2);
INSERT INTO migrations VALUES(22,'2023_01_19_115148_update_form_options_table',2);
INSERT INTO migrations VALUES(23,'2023_01_19_115149_create_form_request_metas_table',2);
INSERT INTO migrations VALUES(24,'2023_02_13_134607_create_types_metas_table',2);
INSERT INTO migrations VALUES(25,'2023_02_13_134629_create_accounts_table',2);
INSERT INTO migrations VALUES(26,'2023_02_13_134649_create_accounts_metas_table',2);
INSERT INTO migrations VALUES(27,'2023_02_13_134841_create_contacts_table',2);
INSERT INTO migrations VALUES(28,'2023_02_13_134941_create_contacts_metas_table',2);
INSERT INTO migrations VALUES(29,'2023_02_13_143941_create_typables_table',2);
INSERT INTO migrations VALUES(30,'2023_06_13_143941_drop_unique_key_from_types_table',2);
INSERT INTO migrations VALUES(31,'2023_08_15_110333_create_tickets_table',2);
INSERT INTO migrations VALUES(32,'2023_08_15_110444_create_ticket_comments_table',2);
INSERT INTO migrations VALUES(33,'2023_09_11_224125_create_comments_table',2);
INSERT INTO migrations VALUES(34,'2023_11_07_11_1111_00_create_products_table',2);
INSERT INTO migrations VALUES(35,'2023_11_07_11_1111_01_create_product_metas_table',2);
INSERT INTO migrations VALUES(36,'2023_11_07_11_1111_02_create_product_reviews_table',2);
INSERT INTO migrations VALUES(37,'2023_11_07_11_1111_03_create_product_has_tags_table',2);
INSERT INTO migrations VALUES(38,'2023_11_07_11_1111_04_create_product_has_collection_table',2);
INSERT INTO migrations VALUES(39,'2023_11_07_11_1111_05_create_product_has_categories_table',2);
INSERT INTO migrations VALUES(40,'2023_11_15_100221_create_carts_table',2);
INSERT INTO migrations VALUES(41,'2023_11_15_100232_create_searches_table',2);
INSERT INTO migrations VALUES(42,'2023_11_15_100542_create_wishlists_table',2);
INSERT INTO migrations VALUES(43,'2023_11_15_100658_create_comparisons_table',2);
INSERT INTO migrations VALUES(44,'2023_11_15_100915_create_downloads_table',2);
INSERT INTO migrations VALUES(45,'2023_11_15_140820_create_coupons_table',2);
INSERT INTO migrations VALUES(46,'2023_11_15_140821_create_companies_table',2);
INSERT INTO migrations VALUES(47,'2023_11_15_140821_create_gift_cards_table',2);
INSERT INTO migrations VALUES(48,'2023_11_15_140822_create_referral_codes_table',2);
INSERT INTO migrations VALUES(49,'2023_11_15_140826_create_branches_table',2);
INSERT INTO migrations VALUES(50,'2023_11_15_140856_create_shipping_vendors_table',2);
INSERT INTO migrations VALUES(51,'2023_11_15_140857_create_deliveries_table',2);
INSERT INTO migrations VALUES(52,'2023_11_15_140944_create_shipping_prices_table',2);
INSERT INTO migrations VALUES(53,'2023_11_15_140961_create_orders_table',2);
INSERT INTO migrations VALUES(54,'2023_11_15_140965_create_orders_items_table',2);
INSERT INTO migrations VALUES(55,'2023_11_15_140970_create_order_logs_table',2);
INSERT INTO migrations VALUES(56,'2023_11_15_140975_create_order_metas_table',2);
INSERT INTO migrations VALUES(57,'2023_11_23_190637_themes_settings',2);
INSERT INTO migrations VALUES(58,'2023_11_25_144235_create_invoices_table',2);
INSERT INTO migrations VALUES(59,'2023_11_25_144236_create_invoices_items_table',2);
INSERT INTO migrations VALUES(60,'2023_11_25_144237_create_invoice_metas_table',2);
INSERT INTO migrations VALUES(61,'2023_11_26_144237_create_invoice_logs_table',2);
INSERT INTO migrations VALUES(62,'2023_12_11_132666_create_account_requests_table',2);
INSERT INTO migrations VALUES(63,'2023_12_11_132699_create_account_request_metas_table',2);
INSERT INTO migrations VALUES(64,'2022_12_14_083707_create_settings_table',3);
INSERT INTO migrations VALUES(65,'2023_12_55_234555_ordering_settings',3);
INSERT INTO migrations VALUES(66,'2023_12_55_234566_ordering_settings',3);
INSERT INTO migrations VALUES(67,'2024_07_15_150609_create_personal_access_tokens_table',3);
INSERT INTO migrations VALUES(68,'2024_07_28_092915_create_payment_gateways_table',3);
INSERT INTO migrations VALUES(69,'2024_07_28_104943_create_payments_table',3);
INSERT INTO migrations VALUES(70,'2024_07_28_104949_payment_logs_table',3);
INSERT INTO migrations VALUES(71,'2024_09_11_143941_update_types_table',3);
INSERT INTO migrations VALUES(72,'2024_09_17_085824_create_codes_table',3);
INSERT INTO migrations VALUES(73,'2024_09_17_113838_add_team_id_to_ecommerce',3);
INSERT INTO migrations VALUES(74,'2024_09_18_150652_add_team_id_to_categories_table',3);
INSERT INTO migrations VALUES(75,'2024_09_21_185907_add_code_to_orders_items_table',3);
INSERT INTO migrations VALUES(76,'2026_04_28_192210_add_digital_meta_to_products_table',4);
INSERT INTO migrations VALUES(77,'2026_04_29_062603_create_media_table',5);
INSERT INTO migrations VALUES(78,'2026_04_29_150828_create_service_configurations_table',6);
INSERT INTO migrations VALUES(79,'2026_05_02_023354_make_account_id_nullable_on_orders_table',7);
INSERT INTO migrations VALUES(80,'2026_05_02_023748_make_account_id_nullable_on_orders_items_table',8);
INSERT INTO migrations VALUES(81,'2026_05_02_071119_add_is_active_to_users_table',9);
INSERT INTO migrations VALUES(82,'2026_05_02_145319_add_wallet_fields_to_users_table',10);
INSERT INTO migrations VALUES(83,'2026_05_02_145423_create_search_histories_table',11);
INSERT INTO migrations VALUES(84,'2026_05_02_160704_create_reviews_table',12);
INSERT INTO migrations VALUES(85,'2026_05_02_161300_create_wallet_transactions_table',13);
INSERT INTO migrations VALUES(86,'2026_05_02_163248_create_personal_access_tokens_table',14);
INSERT INTO migrations VALUES(87,'2026_05_03_091840_add_company_and_branch_to_products_table',14);
INSERT INTO migrations VALUES(88,'2026_05_03_122758_sync_users_to_accounts',15);
