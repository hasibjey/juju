<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Http\Controllers\Controller;
use App\Models\Navigation;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\Str;

class NavigationController extends Controller
{
    /**
     * Index method of NavigationController
     * 
     * @param Request $request
     * 
     * @return \Illuminate\Contracts\View\View
     */
    public function index(Request $request)
    {
        $src = $request->src ?? null;
        $uid = $request->uid ? decrypt($request->uid) : null;
        $update = null;

        $items = Navigation::when($src, function ($q) use ($src) {
            $q->where('title', 'like', "%$src%");
        })->get();

        if ($uid) {
            $update = $items->find($uid);
        }
        return view('pages.navigation', compact('src', 'uid', 'items', 'update'));
    }

    /**
     * Create a new navigation.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:navigations'
        ]);

        Navigation::insert([
            'title' => Str::ucfirst($request->title),
            'slug' => Common::Slug($request->title),
            'created_at' => Carbon::now()
        ]);

        flash()->option('timeout', '1500')->success('Navigation create successfully...');
        return Redirect::route('navigation.create');
    }

    /**
     * Toggle the status of a navigation.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function status(Request $request)
    {
        $id = decrypt($request->id);
        $nav = Navigation::findOrFail($id);
        $nav->status ^= 1;
        $nav->save();

        flash()->option('timeout', '1500')->success('Navigation status updated...');
        return Redirect::route('navigation.create');
    }

    /**
     * Update an existing navigation.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string'
        ]);

        Navigation::find($request->id)->update([
            'title' => Str::ucfirst($request->title),
            'slug' => Common::Slug($request->title),
        ]);

        flash()->option('timeout', '1500')->success('Navigation update successfully...');
        return Redirect::route('navigation.create');
    }

    /**
     * Delete a navigation.
     *
     * @param string $id The id of the navigation to delete.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $id = decrypt($id);
        Navigation::findOrFail($id)->delete();

        flash()->option('timeout', '1500')->success('Navigation delete successfully...');
        return Redirect::route('navigation.create');
    }
}
