<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Support\Str;
use App\Http\Requests\Api\V1\ProductRequest;

class ProductApiController extends Controller
{
  public function index()
    {
        $products = Product::with(['brand', 'category', 'allImages', 'variants.attributeValues.attribute'])
            ->where('status', true)
            ->latest()
            ->paginate(15);

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with(['brand', 'category', 'variants.attributeValues.attribute'])->findOrFail($id);

        return response()->json($product);
    }
}


