<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerContoller extends Controller
{
    public function index(Request $request)
    {
        $src = $request->src ?? null;

        $items = User::where('role', 'user')->where('name', 'like', "%$src%")->get();

        return view('pages.customer', compact('items'));
    }
}
