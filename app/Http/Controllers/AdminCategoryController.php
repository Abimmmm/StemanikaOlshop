<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
class AdminCategoryController extends Controller
{
    public function store(Request $request){
        $this->validate($request,[
            'category' => 'required',
            'image' => 'required|mimes:jpeg,jpg,png'
        ]);
        $image = $request->file('image');
        $image->storeAs('public/image',$image->hashName());
        $add = Category::create([
            'category' => $request->category,
            'image' => $image->hashName(),
        ]);
        $category = Category::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil ditambah');
    }
    public function delete($id){
        //get post by ID
        $delete = Category::where('category_id',$id);
        $delete->delete();

        $category = Category::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil dihapus');
    }

    public function update(Request $request){
        $this->validate($request,[
            'category' => 'required',
            'image' => 'required|mimes:jpeg,jpg,png'
        ]);
        $image = $request->file('image');
        $image->storeAs('public/image',$image->hashName());
        Category::where('category_id', $request->category_id)->update([
            'category' => $request->category,
            'image' => $image->hashName(),
        ]);
        $category = Category::latest()->get();
        return redirect()->back()->with('message', 'Data berhasil diupdate');
    }
}

