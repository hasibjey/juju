<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Slug;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    protected $imagePath = '/images/brands/';
    protected $width = 64;
    protected $height = 64;

    /**
     * Index brand page
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    function index(Request $request)
    {
        $src = $request->src ?? null;
        $uid = $request->uid ? decrypt($request->uid) : null;
        $update = null;

        $items = Brand::when($src, function ($q) use ($src) {
            $q->where('title', 'like', "%$src%");
        })->get();

        if ($uid) {
            $update = $items->find($uid);
        }
        return view('pages.brand', compact('src', 'uid', 'items', 'update'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     *
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:categories'
        ]);

        DB::beginTransaction();
        try {
            $last_id = Brand::insertGetId([
                'title' => Str::ucfirst($request->title),
                'slug' => Common::Slug($request->title),
                'created_at' => Carbon::now()
            ]);

            $imageUrl = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = Common::Slug($request->title) . '_' . date('ymdish');
                $imageUrl = $this->imagePath . $imageName . '.webp';
                Common::ImageUploadSize($image, $this->width, $this->height, $imageUrl);

                Brand::find($last_id)->update([
                    'image' => $imageUrl,
                ]);
            }

            Slug::insert([
                'slug' => Common::Slug($request->title),
                'type' => 'brand',
                'type_id' => $last_id,
                'created_at' => Carbon::now()
            ]);

            DB::commit();

            flash()->option('timeout', '1500')->success('Brand create successfully...');
            return Redirect::route('brand.create');
        } catch (\Throwable $th) {
            DB::rollBack();
            flash()->option('timeout', '1500')->success('Failed to add brand. Please try again.');
            return Redirect::route('brand.create');
        }
    }

    /**
     * Update the specified brand in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     *
     * @throws \Throwable
     */
    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string'
        ]);

        DB::beginTransaction();
        try {
            Brand::find($request->id)->update([
                'navigation_id' => $request->navigation,
                'title' => Str::ucfirst($request->title),
                'slug' => Common::Slug($request->title),
            ]);

            $imageUrl = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = Common::Slug($request->title) . '_' . date('ymdish');
                $imageUrl = $this->imagePath . $imageName . '.webp';
                Common::ImageUploadSize($image, $this->width, $this->height, $imageUrl);

                Brand::find($request->id)->update([
                    'image' => $imageUrl,
                ]);
            }

            Slug::where('type', 'brand')->where('type_id', $request->id)->update([
                'slug' => Common::Slug($request->title),
                'type' => 'brand',
                'type_id' => $request->id,
            ]);

            DB::commit();

            flash()->option('timeout', '1500')->success('Brand update successfully...');
            return Redirect::route('brand.create');
        } catch (\Throwable $th) {
            DB::rollBack();
            flash()->option('timeout', '1500')->success('Failed to update brand. Please try again.');
            return Redirect::route('brand.create');
        }
    }

    /**
     * Toggle the status of a brand.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function status(Request $request)
    {
        $id = decrypt($request->id);
        $nav = Brand::findOrFail($id);
        $nav->status ^= 1;
        $nav->save();

        flash()->success('Brand status updated...');
        return Redirect::route('brand.create');
    }

    public function imageDelete($id)
    {
        $image = Brand::find($id);
        if ($image) {
            if (file_exists(public_path($image->image)))
                unlink(public_path($image->image));
            $image->update([
                'image' => null
            ]);
            return response()->json(['success' => true]);
        }
    }

    /**
     * Destroy the specified brand in storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\RedirectResponse
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function destroy($id)
    {
        $id = decrypt($id);
        $item = Brand::findOrFail($id);

        if (file_exists(public_path($item->image)))
            unlink(public_path($item->image));

        $item->delete();
        Slug::where('type', 'brand')->where('type_id', $id)->delete();

        flash()->success('Brand delete successfully...');
        return Redirect::route('brand.create');
    }
}
