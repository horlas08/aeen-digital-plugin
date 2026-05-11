<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use TomatoPHP\FilamentCms\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('type', 'digital')->where('is_activated', true);

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');

            // Record Search History
            \TomatoPHP\FilamentEcommerce\Models\Search::updateOrCreate(
                ['search' => $request->search],
                ['count' => \DB::raw('count + 1')]
            );
        }

        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->with('category')->latest()->paginate(20);

        return response()->json($products);
    }

    public function categories()
    {
        $categories = Category::where('for', 'product')->where('type', 'category')->get();
        return response()->json($categories);
    }

    public function show($slug)
    {
        $product = Product::where('slug', $slug)
            ->with(['category', 'productMetas', 'reviews' => function($q) {
                $q->where('is_approved', true)->with('user');
            }])
            ->firstOrFail();

        return response()->json([
            'product' => $product,
            'average_rating' => $product->reviews()->where('is_approved', true)->avg('rating') ?? 0,
            'review_count' => $product->reviews()->where('is_approved', true)->count(),
        ]);
    }
}
