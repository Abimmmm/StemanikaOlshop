<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;

class ItemOrderController extends Controller
{
    public function delete($id){
        $delete = Order::where('order_id',$id);
        $delete->delete();

        return redirect()->back()->with('message', 'Data berhasil dihapus');
    }
}
