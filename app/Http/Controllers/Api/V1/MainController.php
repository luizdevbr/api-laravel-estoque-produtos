<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ApiResponse;

class MainController extends Controller
{
    public function status()
    {
        return ApiResponse::success(
            [
                'currentStatusString' => 'API is running',
                'serverDate' => now()->toDateString(),
                'serverTime' => now()->toTimeString(),
                'serverTimestamp' => now()->timestamp,
                'serverTimezone' => now()->timezoneName,
                'apiVersion' => 'v1' 
            ]
        );
    }

    public function listCategories()
    {
        $categories = Category::all(['id', 'name', 'description']);
        
        return ApiResponse::success([
            'categories' => $categories,
            'totalCategories' => $categories->count(),
        ]);
    }

    public function listProducts()
    {
        $products = Product::with('category:id,name,description')
                                ->get(['name', 'description', 'category_id']);
        
        $products->transform(function ($product) {
            return [
                'name' => $product->name,
                'description' => $product->description,
                'category' => [
                    'name' => $product->category->name,
                    'description' => $product->category->description,
                ]
            ];
        });

        return ApiResponse::success([
            'products' => $products,
            'totalProducts' => $products->count(),
        ]);
    }
}
