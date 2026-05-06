<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use AeenDigital\DigitalServices\Ecommerce\DigitalProductCatalog;
use TomatoPHP\FilamentEcommerce\Models\Product;
use TomatoPHP\FilamentCms\Models\Category;
use Illuminate\Support\Str;

class SyncDigitalCatalog extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'store:sync-catalog {--driver=all : Specific driver to sync or all}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync products from digital service providers into the ecommerce catalog';

    /**
     * Execute the console command.
     */
    public function handle(DigitalProductCatalog $catalogService)
    {
        $this->info('Starting digital catalog sync...');

        $driverOption = $this->option('driver');
        $drivers = $driverOption === 'all' ? null : explode(',', $driverOption);

        // Filter out inactive drivers using ServiceConfiguration
        $inactiveDrivers = \App\Models\ServiceConfiguration::where('is_active', false)->pluck('driver')->toArray();

        if ($drivers === null) {
            // Get all registered drivers minus inactive
            $allDrivers = app('digital-service')->resolveAvailableDrivers();
            $drivers = array_diff($allDrivers, $inactiveDrivers);
        } else {
            $drivers = array_diff($drivers, $inactiveDrivers);
        }

        if (empty($drivers)) {
            $this->info('No active drivers to sync.');
            return Command::SUCCESS;
        }

        try {
            $products = $catalogService->fetch($drivers);
            $this->info('Fetched ' . count($products) . ' merged products from providers.');

            $bar = $this->output->createProgressBar(count($products));
            $bar->start();

            $categoryMap = config('digital-services-ecommerce.category_map', []);

            foreach ($products as $productData) {
                // Ensure category exists
                $categoryName = $categoryMap[$productData->category] ?? ucfirst($productData->category);
                $categorySlug = Str::slug($categoryName);

                $category = Category::withTrashed()->where('slug', $categorySlug)->first();
                if (!$category) {
                    $category = Category::create([
                        'slug' => $categorySlug,
                        'for' => 'product',
                        'type' => 'category',
                        'name' => ['en' => $categoryName],
                        'is_active' => true,
                    ]);
                } else if ($category->trashed()) {
                    $category->restore();
                    $category->is_active = true;
                    $category->save();
                }

                // Upsert product using provider_product_id (we use the merged key as the unique id)
                // Actually the merged key is the $productData->id (category::slug)
                $mergedKey = $productData->id;

                $meta = $productData->metadata;
                $meta['domain'] = $productData->category;

                // Build a slug: short product name + 8-char hash of the full merged key
                $slugBase   = Str::slug(Str::limit($productData->name, 40, ''));
                $slugSuffix = substr(md5($mergedKey), 0, 8);
                $slug       = $slugBase . '-' . $slugSuffix;

                Product::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'provider_product_id' => $mergedKey,
                        'type'               => 'digital',
                        'name'               => ['en' => $productData->name],
                        'price'              => $productData->price,
                        'category_id'        => $category->id,
                        'is_activated'       => $productData->available,
                        'has_unlimited_stock' => true,
                        'is_in_stock'        => $productData->available,
                        'has_options'        => false,
                        'has_multi_price'    => false,
                        'meta'               => $meta,
                    ]
                );

                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
            $this->info('Catalog sync completed successfully.');

        } catch (\Throwable $e) {
            $this->error('Sync failed: ' . $e->getMessage());
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}
