<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function store(Request $request) {
        $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'name' => 'required|string|max:255',
            'desc' => 'required|string|max:255',
            'image' => 'required',
        ]);
        $product = new Product();
        $fileName = Str::random(10) . '.'. $request->image->extension();
        $request->image->move(public_path('p'), $fileName);

        $product->category_id = $request->category_id;
        $product->name = $request->name;
        $product->desc = $request->desc;
        $product->image = $fileName;
        $product->save();
        return redirect()->back()->with('message','Data berhasil ditambah');
    }

    public function show(Product $product) {
        $products = Product::all()->get();
        return view('toko.adminDashBoard.adminView.viewAllProducts',["products" => $products]);
    }

    public function edit(Product $product, Request $request) {
        return view('Admin/Verifikasi', [
            'myProduct' => $product->find($request->id)
        ]);
    }

    public function update(Request $request, Product $product) {

        $request->validate([
            'category_id' => 'exists:categories,category_id',
            'name' => 'string|max:255',
            'desc' => 'string|max:255',
        ]);

        if ($request->image) {
            // Hapus image lama
            $file = $product::where('product_id',$request->id)->value('image');
            $image_path = public_path("p/" . $file);
            unlink($image_path);

            // simpen image baru
            $fileName = Str::random(10) . '.'. $request->image->extension();
            $request->file->move(public_path('p'), $fileName);

        }

        $product::where('product_id', $request->id)->update([
            'category_id' => $request->category_id,
            'name' => $request-> name,
            'desc' => $request->desc,
            'image' => $fileName,

        ]);
        return redirect()->back()->with('message', 'Update berhasil');
    }

    public function destroy(Product $product, Request $request) {
        // Hapus image lama
        $file = $product::where('product_id',$request->id)->value('image');
        $image_path = public_path("p/" . $file);
        unlink($image_path);

        $del = $product::where('product_id',$request->id);
        $del->delete();
        return redirect()->back()->with('message', 'Data berhasil dihapus');
    }
}
