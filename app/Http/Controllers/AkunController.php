<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class AkunController extends Controller
{
    public function update(Request $request) {

        $this->validate($request,[
            'id' => 'required',
            'username' => 'required',
            'fullname' => 'required',
            'phone' => 'required|numeric|regex:/^62\d{10,12}$/',
            'address' => 'required',
            'birthday' => 'required',
            'image' => 'required|mimes:jpeg,jpg,png',
            'gender' => 'required'
        ]);
        $image = $request->file('image');
        $image->storeAs('public/posts',$image->hashName());

        User::where('id', $request->id)->update([
            'username' => $request->username,
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'address' => $request->address,
            'birthday' => $request->birthday,
            'image' => $image->hashName(),
            'gender' => $request->gender,
        ]);
        return redirect($request->url)->with('message', 'Data Berhasil Disimpan!');
    }
}
