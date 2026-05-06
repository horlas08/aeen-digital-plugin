<?php

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use TomatoPHP\FilamentCms\Models\Category;
use TomatoPHP\FilamentEcommerce\Models\Product;

echo "Starting category cleanup...\n";

// Get all product categories
$categories = Category::where('for', 'product')->where('type', 'category')->get();

$grouped = $categories->groupBy(function($c) {
    return $c->getTranslation('name', 'en');
});

$deletedCount = 0;
$updatedProducts = 0;

foreach ($grouped as $name => $cats) {
    if ($cats->count() > 1) {
        // Find the canonical category (let's say the first one)
        $canonical = $cats->first();
        $duplicates = $cats->slice(1);

        echo "Found duplicates for name '{$name}'. Keeping ID {$canonical->id}\n";

        foreach ($duplicates as $duplicate) {
            // Update products pointing to duplicate
            $productsToUpdate = Product::where('category_id', $duplicate->id)->get();
            foreach ($productsToUpdate as $product) {
                $product->category_id = $canonical->id;
                $product->save();
                $updatedProducts++;
            }

            // Delete the duplicate
            $duplicate->delete();
            $deletedCount++;
        }
    }
}

echo "Cleanup finished. Deleted {$deletedCount} duplicate categories. Updated {$updatedProducts} products.\n";
