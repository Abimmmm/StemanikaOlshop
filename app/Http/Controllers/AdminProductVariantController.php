<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\ProductVariant;
use App\Models\Product;

class AdminProductVariantController extends Controller
{
    public function store(Request $request){
        $this->validate($request,[
            'product_id' => 'required|exists:products,id',
            'name' => 'required',
            'sku' => 'required|unique:product_variants,sku',
            'stok' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'required|mimes:jpeg,jpg,png'
        ]);
        $image = $request->file('image');
        $image->storeAs('public/image',$image->hashName());
        ProductVariant::create([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'sku' => $request->sku,
            'stok' => $request->stok,
            'price' => $request->price,
            'image' => $image->hashName(),
        ]);
        $product = Product::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil diTambah');
    }
    public function delete($id){
        $delete = ProductVariant::where('variant_id', $id)->first();
        if ($delete) {
            Storage::delete('public/image/' . $delete->image);
            $delete->delete();
        }

        return redirect()->back()->with('message', 'Data berhasil dihapus');
    }
    public function update(Request $request){
        $this->validate($request,[
            'name' => 'required',
            'stok' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'required|mimes:jpeg,jpg,png'
        ]);
        $image = $request->file('image');
        $image->storeAs('public/image',$image->hashName());
        ProductVariant::where('variant_id',$request->variant_id)->update([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'sku' => $request->sku,
            'stok' => $request->stok,
            'price' => $request->price,
            'image' => $image->hashName(),
        ]);
        $product = Product::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil diTambah');
    }
}
