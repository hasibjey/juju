<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Http\Controllers\Controller;
use App\Models\Color;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class ColorController extends Controller
{
    /**
     * Get color list
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    function index(Request $request)
    {
        $src = $request->src ?? null;
        $uid = $request->uid ? decrypt($request->uid) : null;
        $update = null;

        $items = Color::when($src, function ($q) use ($src) {
            $q->where('name', 'like', "%$src%");
        })->get();

        if ($uid) {
            $update = $items->find($uid);
        }
        return view('pages.color', compact('src', 'uid', 'items', 'update'));
    }

    /**
     * Create a new color.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:colors',
            'code' => 'required|string|unique:colors'
        ]);

        Color::insert([
            'name' => Str::ucfirst($request->name),
            'code' => $request->code,
            'created_at' => Carbon::now()
        ]);

        flash()->option('timeout', 1500)->success('Color create successfully...');
        return Redirect::route('color.create');
    }

    /**
     * Update a color.
     *
     * Validate the request, find the color by id, update the color name and code, flash a success message and redirect to the color create page.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string'
        ]);

        Color::find($request->id)->update([
            'name' => Str::ucfirst($request->name),
            'code' => $request->code,
        ]);

        flash()->option('timeout', 1500)->success('Color update successfully...');
        return Redirect::route('color.create');
    }

    /**
     * Delete the specified color.
     *
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function destroy($id)
    {
        $id = encrypt($id);
        $item = Color::findOrFail($id);
        $item->delete();

        flash()->option('timeout', 1500)->success('Color delete successfully...');
        return Redirect::route('color.create');
    }
}
