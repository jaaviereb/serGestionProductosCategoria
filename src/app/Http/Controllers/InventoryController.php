<?php

namespace App\Http\Controllers;

use App\Models\Product;

class InventoryController extends BaseController
{
    public function index()
    {
        $products = Product::with('category')->get();
        return view('inventory.index', compact('products'));
    }
}
