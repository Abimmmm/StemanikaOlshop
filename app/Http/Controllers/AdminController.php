<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Category;
use App\Models\CartItems;
use App\Models\Rating;
use App\Models\Order;
class AdminController extends Controller
{
    public function index(){
        if(session('adminAuth')){
        $user = User::latest()->get();
        $kategori = Category::latest()->get();
        $variant = ProductVariant::latest()->get();
        $rating = Rating::latest()->get();
        $product = Product::latest()->get();
        $order = Order::latest()->get();
        return view("admin.index",compact('user','kategori','rating','variant','product','order'));
        }else{
            return redirect()->route('adminLogin');
        }
    }
    public function viewCustomers(){
        if(session('adminAuth')){
        $user = User::latest()->get();
        return view("admin.viewCustomers",compact('user'));
    }else{
        return redirect()->route('adminLogin');
    }
    }
    public function viewCategories(){
        if(session('adminAuth')){
        $category = Category::latest()->get();
        $kategori = Category::latest()->get();
        return view("admin.viewCategories",compact('category','kategori'));
    }else{
        return redirect()->route('adminLogin');
    }
    }
    public function viewAllProduct(){
        if(session('adminAuth')){
        $product = Product::latest()->get();
        $category = Category::latest()->get();
        return view("admin.viewAllProducts",compact('product','category'));
        }else{
            return redirect()->route('adminLogin');
        }
    }
    public function viewAllRating(){
        if(session('adminAuth')){
        $user = User::latest()->get();
        $product = Product::latest()->get();
        $rating = Rating::latest()->get();
        return view("admin.viewAllRating",compact('rating','product','user'));
    }else{
        return redirect()->route('adminLogin');
    }
    }
    public function viewAllProductVariant($id){
        if(session('adminAuth')){
        $variant = ProductVariant::where('product_id',$id)->get();
        $product = Product::where('id',$id)->get();
        return view("admin.viewAllProductsVariant",compact('variant','product'));
        }else{
            return redirect()->route('adminLogin');
        }
    }
    public function viewAllOrders(){
        if(session('adminAuth')){
        $order = Order::latest()->get();
        $user = User::whereIn('id',array_column($order->toArray(),'user_id'))->get();
        return view("admin.viewAllOrders",compact('order','user'));
    }else{
        return redirect()->route('adminLogin');
    }
    }
}
