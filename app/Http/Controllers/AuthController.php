<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Hash;
use Session;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 

class AuthController extends Controller
{
    public function login()
    {
        return view('toko.auth.userlogin');
    }
    public function registration()
    {
        return view('toko.auth.userregister');
    }
    public function customLogin(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $id = Auth::id();
            session(['id' => $id]);
            $request->session()->regenerate();
            return redirect('/')
                ->withSuccess('Signed in');
        }
        $error = "Your password or email is incorrect";
        return view('toko.auth.userlogin',compact('error'));
    }
    public function customRegistration(Request $request)
    {
        $this->validate($request,[
            'username' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:1',
            'fullname' => 'required',
            'confirmpassword' => 'required',
        ]);
        if($request->password == $request->confirmpassword){
        $user = User::create([
            'username' => $request->username,
            'fullname' => $request->fullname,
            'email' => $request->email,
            'address' => 'Unknown',
            'phone' => '',
            'birthday' => '',
            'image' => 'Unknown',
            'gender' => 'Unknown',
            'password' => bcrypt($request->password)
        ]);
        Auth::login($user);
        session()->put('id', $user->id);
        return redirect('/')->with(['success' => 'Data Berhasil Disimpan!']);
    }else{
        $errorRegister = "Password and confirm password do not match";
        return view('toko.auth.userregister',compact('errorRegister'));
    }
    }
    public function dashboard()
    {
        if (Auth::check()) {
            return view('toko.index');
        }
        return redirect("login")->withSuccess('You are not allowed to access');
    }
    public function signOut()
    {
        Session::flush();
        Auth::logout();
        return redirect('/');
    }
}
