<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
class AdminOrderController extends Controller
{
    public function update($id){
        Order::where('order_id', $id)->update([
            'order_status' => 'Paket sedang dikemas',
            'track' => 'Paket berada di StemanikaOlShop',
        ]);
        return redirect()->route('viewAllOrders');
    }
    public function update2($id){
        Order::where('order_id', $id)->update([
            'order_status' => 'Paket telah dikirim ke kurir',
            'track' => 'Paket berada di kurir JNE',
        ]);
        return redirect()->route('viewAllOrders');
    }
    public function update3($id){
        $order = Order::where('order_id',$id)->get();
        $user = User::whereIn('id',array_column($order->toArray(),'user_id'))->get();
        foreach($user as $users){}
        Order::where('order_id', $id)->update([
            'order_status' => 'Paket sedang diperjalanan',
            'track' => 'Paket sedang menuju ke '.$users->address,
        ]);
        return redirect()->route('viewAllOrders');
    }
    public function update4($id){
        $order = Order::where('order_id',$id)->get();
        $user = User::whereIn('id',array_column($order->toArray(),'user_id'))->get();
        foreach($user as $users){}
        Order::where('order_id', $id)->update([
            'order_status' => 'Paket telah sampai',
            'track' => 'Paket telah sampai di '.$users->address,
        ]);
        return redirect()->route('viewAllOrders');
    }
}
