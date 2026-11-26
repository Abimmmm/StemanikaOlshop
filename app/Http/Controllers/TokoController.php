<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// Modles
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\Category;
use App\Models\CartItems;
use App\Models\Rating;
use App\Models\Order;
use App\Models\OrderItems;

use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Auth;


class TokoController extends Controller
{
    public function index(): View
    {
        //get posts
        $category = Category::latest()->paginate(6);
        $product = Product::latest()->paginate(6);
        $new = Product::latest()->get();
        $newproduct = $new->slice(0,3);
        $newproduct2 = $new->slice(3,3);
        $newproduct3 = $new->slice(6,3);
        $id = session('id');
        $user = User::find($id);
        $ratings = Rating::whereIn('product_id', array_column($new->toArray(), 'id'))->get();
        $variant = ProductVariant::latest()->get();
        $category = Category::latest()->get();
        $cart = CartItems::where('user_id', $id)->get();
        $order = Order::where('user_id', $id)->get();
        //render view with posts
        return view("toko.index", compact('category', 'product','user','cart','order','newproduct','newproduct2','newproduct3','variant','category','ratings'));
    }
    public function search(Request $request): View
    {
        $query = $request->input('query');
        $cart = CartItems::where('user_id', session('id'))->get();
        $categ_id = Category::where('category', 'like', '%' . $query . '%')->value('category_id');
        $product = Product::where('name', 'like', '%' . $query . '%')
            ->orWhere('category_id', $categ_id)
            ->latest()
            ->get();
        $search = $product->slice(0,8);
        $order = Order::where('user_id', session('id'))->get();
        $category = Category::latest()->take(8)->get();
        $id = session('id');
        $user = User::find($id);
        $searchCategoryy = Category::whereIn('category_id', array_column($search->toArray(), 'category_id'))->get();
        $variants = ProductVariant::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $ratings = Rating::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $pages = 1;
        session(['search_results' => $product]);
        session(['query' => $query]);
        return view('toko.search', compact('query','cart','search', 'category','user','variants','ratings','searchCategoryy','pages','order'));
    }
    public function searchPaginate($page){
        if (!session('search_results')) {
            return redirect()->route('search', ['query' => session('query', '')]);
        }
        // page 1
        if($page == 1){
        $searchPaginate = session('search_results');
        $query = session('query');
        $search = $searchPaginate->slice(0,8);
        $category = Category::latest()->take(8)->get();
        $cart = CartItems::where('user_id', session('id'))->get();
        $order = Order::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $searchCategoryy = Category::whereIn('category_id', array_column($search->toArray(), 'category_id'))->get();
        $variants = ProductVariant::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $ratings = Rating::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $pages = 1;
        return view('toko.search', compact('query','cart','search', 'category','user','variants','ratings','searchCategoryy','pages','order')); 
        }
        // page 2
        if($page == 2){
        $searchPaginate = session('search_results');
        $query = session('query');
        $search = $searchPaginate->slice(8,16);
        $category = Category::latest()->take(8)->get();
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $order = Order::where('user_id', session('id'))->get();
        $searchCategoryy = Category::whereIn('category_id', array_column($search->toArray(), 'category_id'))->get();
        $variants = ProductVariant::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $ratings = Rating::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $pages = 2;
        return view('toko.search', compact('query','cart','search', 'category','user','variants','ratings','searchCategoryy','pages','order')); 
        }
        // page 3
        if($page == 3){
        $searchPaginate = session('search_results');
        $query = session('query');
        $search = $searchPaginate->slice(16,24);
        $category = Category::latest()->take(8)->get();
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $searchCategoryy = Category::whereIn('category_id', array_column($search->toArray(), 'category_id'))->get();
        $variants = ProductVariant::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $ratings = Rating::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $order = Order::where('user_id', session('id'))->get();
        $pages = 3;
        return view('toko.search', compact('query','cart','search', 'category','user','variants','ratings','searchCategoryy','pages','order')); 
        }
        // page 4
        if($page == 4){
        $searchPaginate = session('search_results');
        $search = $searchPaginate->slice(24,32);
        $query = session('query');
        $category = Category::latest()->take(8)->get();
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $order = Order::where('user_id', session('id'))->get();
        $user = User::find($id);
        $searchCategoryy = Category::whereIn('category_id', array_column($search->toArray(), 'category_id'))->get();
        $variants = ProductVariant::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $ratings = Rating::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $pages = 4;
        return view('toko.search', compact('query','cart','search', 'category','user','variants','ratings','searchCategoryy','pages','order')); 
        }
        // page 5
        if($page == 5){
        $searchPaginate = session('search_results');
        $search = $searchPaginate->slice(32,40);
        $query = session('query');
        $category = Category::latest()->take(8)->get();
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $order = Order::where('user_id', session('id'))->get();
        $searchCategoryy = Category::whereIn('category_id', array_column($search->toArray(), 'category_id'))->get();
        $variants = ProductVariant::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $ratings = Rating::whereIn('product_id', array_column($search->toArray(), 'id'))->get();
        $pages = 5;
        return view('toko.search', compact('query','cart','search', 'category','user','variants','ratings','searchCategoryy','pages','order')); 
        }
    }
    public function category($id)
    {
        $searchCategory = Category::find($id);
        return view('toko.search', compact('searchCategory'));
    }
    public function showProduct($id): View
    {
        $akun = User::find(session('id'));
        $show = Product::findOrFail($id);
        $order = Order::where('user_id', session('id'))->get();
        $cartId = CartItems::where('user_id', session('id'))->get();
        $ratings = Rating::latest()->where('product_id', $id)->get();
        $reviewer = User::whereIn('id', array_column($ratings->toArray(), 'user_id'))->get();
        $variants = ProductVariant::where('product_id', $id)->get();
        $product = Product::where('category_id', $show->category_id)->where('id', '!=', $id)->take(4)->get();
        if ($product->count() < 4) {
            $extra = Product::where('id', '!=', $id)
                ->whereNotIn('id', $product->pluck('id'))
                ->take(4 - $product->count())
                ->get();
            $product = $product->concat($extra);
        }
        $cart = CartItems::where('product_id', $show->id)->get();
        $categoryName = Category::where('category_id',$show->category_id)->get(); 
        $recommendRatings = Rating::whereIn('product_id', array_column($product->toArray(), 'id'))->get(); 
        $recommendVariant = ProductVariant::whereIn('product_id',array_column($product->toArray(),'id'))->get();
        //render view with post
        return view('toko.product', compact('cartId','akun','show', 'ratings', 'reviewer','variants','product','cart','recommendRatings','categoryName','recommendVariant','order'));
    }
    public function cart(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }
        $user = User::find(session('id'));
        $cart = CartItems::where('user_id', session('id'))->get();
        $product = Product::whereIn('id', array_column($cart->toArray(), 'product_id'))->get();
        $variants = ProductVariant::whereIn('variant_id', array_column($cart->toArray(), 'variant_id'))->get();
        $productRandom = Product::oldest()->take(4)->get();
        $order = Order::where('user_id', session('id'))->get();
        $categoryRandom = Category::whereIn('category_id',array_column($productRandom->toArray(), 'category_id'))->get();
        $variantRandom = ProductVariant::whereIn('product_id',array_column($productRandom->toArray(), 'id'))->get();
        $ratingsRandom = Rating::whereIn('product_id', array_column($productRandom->toArray(), 'id'))->get();
        return view("toko.cart", compact('user','cart','product','variants','productRandom','categoryRandom','variantRandom','ratingsRandom','order'));
    }
    public function gallery($page)
    {
        // page 1
        if($page == 1){
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $order = Order::where('user_id', session('id'))->get();
        $category = Category::latest()->take(8)->get();
        $variants = ProductVariant::latest()->get();
        $ratings = Rating::latest()->get();
        $search = Product::latest()->get()->slice(0,8);
        $pages = 1;
        return view("toko.gallery", compact('cart','search', 'category','user','variants','ratings','pages','order'));
    }  
        // page 2
        if($page == 2){
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $search = Product::latest()->get();
        $order = Order::where('user_id', session('id'))->get();
        $category = Category::latest()->take(8)->get();
        $variants = ProductVariant::latest()->get();
        $ratings = Rating::latest()->get();
        $search = Product::latest()->get()->slice(8,16);
        $pages = 2;
        return view("toko.gallery", compact('cart','search', 'category','user','variants','ratings','pages','order'));
    }
        // page 3
        if($page == 3){
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $search = Product::latest()->get();
        $category = Category::latest()->take(8)->get();
        $variants = ProductVariant::latest()->get();
        $ratings = Rating::latest()->get();
        $search = Product::latest()->get()->slice(16,24);
        $pages = 3;
        $order = Order::where('user_id', session('id'))->get();
        return view("toko.gallery", compact('cart','search', 'category','user','variants','ratings','pages','order'));
    }
        // page 4
        if($page == 4){
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $search = Product::latest()->get();
        $category = Category::latest()->take(8)->get();
        $variants = ProductVariant::latest()->get();
        $ratings = Rating::latest()->get();
        $search = Product::latest()->get()->slice(24,32);
        $pages = 4;
        $order = Order::where('user_id', session('id'))->get();
        return view("toko.gallery", compact('cart','search', 'category','user','variants','ratings','pages','order'));
    }
        // page 5
        if($page == 5){
        $cart = CartItems::where('user_id', session('id'))->get();
        $id = session('id');
        $user = User::find($id);
        $search = Product::latest()->get();
        $category = Category::latest()->take(8)->get();
        $variants = ProductVariant::latest()->get();
        $ratings = Rating::latest()->get();
        $search = Product::latest()->get()->slice(32,40);
        $pages = 5;
        $order = Order::where('user_id', session('id'))->get();
        return view("toko.gallery", compact('cart','search', 'category','user','variants','ratings','pages','order'));
    }
}
    public function akun($id)
    {
        
        $cart = CartItems::where('user_id', session('id'))->get();
        $sessionId = session('id');
        $akun = User::find($id);
        $order = Order::where('user_id', session('id'))->get();
        if ($sessionId != $id) {
            return redirect()->back()->with('error', 'ID tidak cocok.');
        }else{
            return view("toko.akun", compact('akun','cart','order'));
        }
    }
    public function order(): View
    {
        $user = User::find(session('id'));
        $order = Order::where('user_id', session('id'))->get();
        $orderItem = OrderItems::whereIn('order_id',array_column($order->toArray(),'order_id'))->get();
        $cart = CartItems::where('user_id', session('id'))->get();
        $product = Product::whereIn('id', array_column($cart->toArray(), 'product_id'))->get();
        $variants = ProductVariant::whereIn('variant_id', array_column($cart->toArray(), 'variant_id'))->get();
        return view("toko.order", compact('user','product','variants','order','cart'));
    }
    public function orderDetails($id)
    {
        $user = User::find(session('id'));
        $order = Order::where('user_id', session('id'))->get();
        if (!$order->contains('order_id', (int) $id)) {
            return redirect()->route('order');
        }
        $item = OrderItems::where('order_id', $id)->get();
        $product = Product::whereIn('id',array_column($item->toArray(),'product_id'))->get();
        $variant = ProductVariant::whereIn('variant_id',array_column($item->toArray(),'variant_id'))->get();
        $cart = CartItems::where('user_id', session('id'))->get();
        return view("toko.orderItems",compact('item','cart','order','user','product','variant'));
    }
}
