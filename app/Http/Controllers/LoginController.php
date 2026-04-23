<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function show()
    {
        return view('login');
    }

    public function submit(Request $request)
    {
        // تحويل إلى داشبورد المنتجات
        return redirect()->route('products.dashboard');
    }
}
