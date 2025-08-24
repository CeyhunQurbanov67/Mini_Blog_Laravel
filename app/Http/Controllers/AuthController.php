<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Validation\ValidatesRequests;
use App\Models\userss;

class AuthController extends Controller
{
    use ValidatesRequests;

    public function index()
    {
        return view("auth.login");
    }

    public function login_post()
    {
        $this->validate(request(),[
            "name" => "required",
            "password" => "required"
        ]);

        if(auth()->attempt(["name" => request("name"),"password" => request("password")]))
        {
            request()->session()->regenerate();
            return redirect()->route("news.index");
        }
    }

    public function register()
    {
        return view("auth.register");
    }

    public function register_post()
    {
       $this->validate(request(),[
           "name" => "required|string|max:15",
           "email" => "required|email|max:30",
           "password" => "required"
       ]);

       $user = userss::create([
           "name" => request("name"),
           "email" => request("email"),
           "password" => bcrypt(request("password"))
       ]);

       auth()->login($user);
       return redirect()->route("news.index");
    }

    public function cixis()
    {
        auth()->logout();
        session()->flush();
        return redirect()->route("login");
    }
}
