<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class PaymentController extends Controller
{
    public function payment($order_id){
        Order::where('order_id', $order_id)->update([
            'payment_status' => "Sudah dibayar",
        ]);
        return redirect()->back()->with('message', 'Data berhasil diubah');
    }
}
