<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Order;
use App\Models\CartItems;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\OrderItems;

class OrderController extends Controller
{
    public function store(Request $request) {
        $request->validate([
           'user_id' => 'required',
           'variant_ids' => 'required',
           'subtotals' => 'required',
           'total' => 'required',
           'provider' => 'required'
        ]);

        if ($request->comment == null) {
            $comment = '';
        } else {
            $comment = $request->comment;
        }

        if($request->provider == "OVO" || $request->provider == "DANA"){
            $payment = "Sudah dibayar";
        }else{
            $payment = "Belum dibayar";
        }
        
        $order_id = Order::insertGetId([
            'order_date' => now(),
            'user_id' => $request->user_id,
            'order_status' => "Menunggu respon penjual",
            'track' => "None",
            'comments' => $comment,
            'shipper' => "JNE",
            'shipping_price' => $request->shipping_price,
            'total_price' => $request->total,
            'payment_status' => $payment,
            "provider" => $request->provider,
        ], 'order_id');

        // $order_id = $newOrder->order_id;

        $variant_ids = rtrim($request->variant_ids, ".");
        $variant_idss = explode(".",$variant_ids);

        $quantities = rtrim($request->quantities, ".");
        $quantitiess = explode(".",$quantities);

        $subtotals = rtrim($request->subtotals, ".");
        $subtotalss = explode(".",$subtotals);

        for ($i = 0; $i <= count($variant_idss) - 1; $i++) {
            // buat order items
            OrderItems::create([
                'order_id' => $order_id,
                'product_id' => ProductVariant::where('variant_id', $variant_idss[$i])->value('product_id'),
                'variant_id' => $variant_idss[$i],
                'sku' => ProductVariant::where('variant_id', $variant_idss[$i])->value('sku'),
                'quantity' => $quantitiess[$i],
                'subtotal' => $subtotalss[$i],
            ]);
            
            // kurangin stok
            ProductVariant::where('variant_id', $variant_idss[$i])->update([
                'stok' => ProductVariant::where('variant_id', $variant_idss[$i])->value('stok') - $quantitiess[$i],
            ]);

            // delete dari kart
            if (CartItems::where('user_id', $request->user_id)->where('variant_id', $variant_idss[$i])->exists()) {
                CartItems::where('user_id', $request->user_id)->where('variant_id', $variant_idss[$i])->delete();
            }
        }
        return redirect()->back()->with('message', 'suksessssSSSSSSSSSSSSSSSSSSSS');
    }
}
