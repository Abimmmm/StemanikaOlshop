<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CartItems;
use App\Models\ProductVariant;

class CartItemsController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'product_id' => 'required|exists:products,id',
            'variant_id' => 'required|exists:product_variants,variant_id',
            'quantity' => 'numeric',
        ]);

        if ($request->quantity > ProductVariant::where('variant_id', $request->variant_id)->value('stok')) {
            $quantity = ProductVariant::where('variant_id', $request->variant_id)->value('stok');
        } else {
            $quantity = $request->quantity;
        }

        if (CartItems::where('user_id',$request->user_id)->where('variant_id', $request->variant_id)->exists()) 
        {
            if (CartItems::where('user_id',$request->user_id)->where('variant_id', $request->variant_id)->value('quantity') + $quantity > ProductVariant::where('variant_id', $request->variant_id)->value('stok')) {
                CartItems::where('user_id',$request->user_id)->where('variant_id', $request->variant_id)->update([
                    'quantity' => $quantity,
                ]);
            } else {
                CartItems::where('user_id',$request->user_id)->where('variant_id', $request->variant_id)->update([
                    'quantity' => CartItems::where('user_id',$request->user_id)->where('variant_id', $request->variant_id)->value('quantity') + $quantity,
                ]);
            }
        } 

        else 
        {

        CartItems::create([
            'user_id' => $request->user_id,
            'product_id' => $request->product_id,
            'variant_id' => $request->variant_id,
            'sku' => ProductVariant::where('variant_id', $request->variant_id)->value('sku'),
            'quantity' => $quantity,
        ]);

        } 
        return redirect($request->url)->with('message', 'Berhasil ditambah ke cart');
    }

    public function destroy(Request $request) {
        $del = CartItems::where('id',$request->cart_id);
        $del->delete();
        return redirect($request->url)->with('message', 'Berhasil dihapus dari cart');
    }
}
