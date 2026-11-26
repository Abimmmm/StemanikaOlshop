<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Session;
class AdminAuthController extends Controller
{
    public function login(){
        return view("admin.adminLogin");
    }
    public function verify(Request $request){
        if($request->username == 'admin123' && $request->password == '123456789'){
            session(['adminAuth' => 'login']);
            return redirect()->route('admin');
        }else{
            return redirect()->back();
        }
    }
}
