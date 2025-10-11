<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;

class ProductController extends Controller
{
     public function categories($typeId)
    {
        $categories = ProductCategory::where('type_id', $typeId)
                                     ->where('status', 1)
                                     ->get();

        return view('front.category', compact('categories', 'typeId'));
    }


    public function products($categoryId)
    {
        $products = Product::where('category_id', $categoryId)
                           ->where('status', 1)
                           ->get();

        return view('front.product', compact('products', 'categoryId'));
    }

    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('front.product-details', compact('product'));
    }
}
