<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Social;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class SocialController extends Controller
{
    public function index(Request $request)
    {
        $social = Social::select('id', 'icon', 'title', 'link', 'status')->get();
        return view('pages.social', compact('social'));
    }

    public function store(Request $request)
    {
        DB::table('socials')->updateOrInsert(
            ['id' => $request->id],
            [
                'link' => $request->link,
                'status' => $request->link != null ? ($request->status ?? 0) : 0
            ]
        );

        return Redirect::back();
    }
}
