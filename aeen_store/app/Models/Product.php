<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use TomatoPHP\FilamentEcommerce\Models\Product as VendorProduct;

class Product extends VendorProduct
{
    use SoftDeletes;

    protected $fillable = [
        'team_id',
        'company_id',
        'branch_id',
        'category_id',
        'provider_product_id',
        'meta',
        'keywords',
        'name',
        'slug',
        'sku',
        'barcode',
        'type',
        'about',
        'description',
        'details',
        'price',
        'discount',
        'discount_to',
        'vat',
        'is_in_stock',
        'is_activated',
        'is_shipped',
        'is_trend',
        'has_options',
        'has_multi_price',
        'has_unlimited_stock',
        'has_max_cart',
        'min_cart',
        'max_cart',
        'has_stock_alert',
        'min_stock_alert',
        'max_stock_alert',
        'created_at',
        'updated_at'
    ];

    protected $casts = [
        'meta' => 'array',
        'is_in_stock' => 'boolean',
        'is_activated' => 'boolean',
        'is_shipped' => 'boolean',
        'is_trend' => 'boolean',
        'has_options' => 'boolean',
        'has_multi_price' => 'boolean',
        'has_unlimited_stock' => 'boolean',
        'has_max_cart' => 'boolean',
        'has_stock_alert' => 'boolean',
    ];

    public function company()
    {
        return $this->belongsTo(\TomatoPHP\FilamentEcommerce\Models\Company::class);
    }

    public function branch()
    {
        return $this->belongsTo(\TomatoPHP\FilamentEcommerce\Models\Branch::class);
    }
}
