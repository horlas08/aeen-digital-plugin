<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use TomatoPHP\FilamentEcommerce\Models\Order as VendorOrder;

class Order extends VendorOrder
{
    use SoftDeletes;
}
