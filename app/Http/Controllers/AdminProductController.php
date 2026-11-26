<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use App\Models\Category;

class AdminProductController extends Controller
{
    public function store(Request $request){
        $this->validate($request,[
            'category_id' => 'required',
            'name' => 'required',
            'desc' => 'required',
            'image' => 'required|mimes:jpeg,jpg,png'
        ]);
        $image = $request->file('image');
        $image->storeAs('public/image',$image->hashName());
        Product::create([
            'name' => $request->name,
            'desc' => $request->desc,
            'category_id' => $request->category_id,
            'image' => $image->hashName(),
        ]);
        $product = Product::latest()->get();
        $category = Category::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil ditambah');
    }
    public function delete($id){
        $delete = Product::find($id);
        Storage::delete('public/image/'. $delete->image);
        $delete->delete();

        $product = Product::latest()->get();
        $category = Category::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil dihapus');
    }
    public function update(Request $request){
        $this->validate($request,[
            'category_id' => 'required',
            'name' => 'required',
            'desc' => 'required',
            'image' => 'required|mimes:jpeg,jpg,png'
        ]);
        $image = $request->file('image');
        $image->storeAs('public/image',$image->hashName());
        Product::where('id', $request->id)->update([
            'name' => $request->name,
            'desc' => $request->desc,
            'category_id' => $request->category_id,
            'image' => $image->hashName(),
        ]);
        $product = Product::latest()->get();
        $category = Category::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil diupdate');
    }
}
