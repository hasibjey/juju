<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Size;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class SizeController extends Controller
{
    /**
     * Index of size
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    function index(Request $request)
    {
        $src = $request->src ?? null;
        $uid = $request->uid ? decrypt($request->uid) : null;
        $update = null;

        $items = Size::when($src, function ($q) use ($src) {
            $q->where('title', 'like', "%$src%");
        })->get();

        if ($uid) {
            $update = $items->find($uid);
        }
        return view('pages.size', compact('src', 'uid', 'items', 'update'));
    }

    /**
     * Create a new size.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'size' => 'required|string|unique:sizes,title',
        ]);

        Size::insert([
            'title' => Str::ucfirst($request->size),
            'created_at' => Carbon::now()
        ]);

        flash()->option('timeout', '1500')->success('Size create successfully...');
        return Redirect::route('size.create');
    }

    /**
     * Update an existing size.
     *
     * Validate the request, find the size by id, update the size title, flash a success message and redirect to the size create page.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'size' => 'required|string',
        ]);

        Size::find($request->id)->update([
            'title' => Str::ucfirst($request->size),
        ]);

        flash()->option('timeout', '1500')->success('Size update successfully...');
        return Redirect::route('size.create');
    }

    public function destroy($id)
    {
        $id = decrypt($id);
        $item = Size::findOrFail($id);
        $item->delete();

        flash()->option('timeout', '1500')->success('Size delete successfully...');
        return Redirect::route('size.create');
    }
}
