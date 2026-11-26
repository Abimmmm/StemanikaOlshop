<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductVariant;

class ProductVariantController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'product_id' => "required|exists:products,product_id",
            "name" => "required",
            "sku" => "required|unique",
            "stok" => "required|numeric",
            "price" => "required|numeric",
        ]);

        ProductVariant::create([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'sku' => $request->sku,
            'stok' => $request->stok,
            'price' => $request->price
        ]);
        return redirect()->back()->with('message','Data berhasil ditambah');
    }
}
