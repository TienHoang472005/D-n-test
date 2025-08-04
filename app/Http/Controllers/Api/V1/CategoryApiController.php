<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\Category;
use App\Http\Controllers\Controller;

class CategoryApiController extends Controller
{
    public function index()
    {
        $categories = Category::with('children')
            ->where('status', 1)
            ->latest() 
            ->paginate(20);

        return response()->json($categories);
    }

    public function show($id)
    {
        $product = Category::with(['parent', 'children', 'products'])->findOrFail($id);

        return response()->json($product);
    }

}
