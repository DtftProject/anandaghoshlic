<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductType;

class ProductController extends Controller
{
    //  public function categories($typeId)
    // {
    //     $categories = ProductCategory::where('type_id', $typeId)
    //                                  ->where('status', 1)
    //                                  ->get();

    //     return view('front.category', compact('categories', 'typeId'));
    // }

public function categories($slug)
{
    // 1️⃣ Find the category by slug
    $type = ProductType::where('slug', $slug)
                               ->firstOrFail(); // 404 if not found

    // 2️⃣ Get the category ID
    $typeId = $type->id;

    // 3️⃣ Fetch all categories with the same type_id (optional)
    $categories = ProductCategory::where('type_id', $typeId)
                                 ->where('status', 1)
                                 ->get();

    return view('front.category', compact('categories', 'typeId'));
}




    // public function products($categoryId)
    // {
    //     $products = Product::where('category_id', $categoryId)
    //                        ->where('status', 1)
    //                        ->get();

    //     return view('front.product', compact('products', 'categoryId'));
    // }

        public function products($slug)
        {

            $category = ProductCategory::where('slug', $slug)
                                    ->where('status', 1)
                                    ->firstOrFail(); 


            $categoryId = $category->id;

            $products = Product::where('category_id', $categoryId)
                            ->where('status', 1)
                            ->get();

            return view('front.product', compact('products', 'categoryId'));
        }


    public function show($slug)
    {
        // $product = Product::with('category')->findOrFail($id);
          $product = Product::with('category')
                      ->where('slug', $slug)
                      ->firstOrFail();
        return view('front.product-details', compact('product'));
    }
}
