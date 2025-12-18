<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Http\Controllers\Controller;
use App\Http\Middleware\RolePermission;
use App\Models\Category;
use App\Models\Navigation;
use App\Models\Slug;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * Define middleware for role-based permissions
     *
     * @return array
     */
    public static function middleware(): array
    {
        return [
            // new Middleware(RolePermission::class . ':category view', only: ['index']),
            // new Middleware(RolePermission::class . ':category create', only: ['store']),
            // new Middleware(RolePermission::class . ':category update', only: ['update']),
            // new Middleware(RolePermission::class . ':category delete', only: ['destroy']),
        ];
    }


    protected $imagePath = '/images/categories/';
    protected $width = 64;
    protected $height = 64;


    /**
     * Display list of categories
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $src = $request->src ?? null;
        $uid = $request->uid ? decrypt($request->uid) : null;
        $update = null;

        $navigations = Navigation::select('id', 'title')->get();

        $items = Category::with('Navigation')->when($src, function ($q) use ($src) {
            $q->where('title', 'like', "%$src%");
        })->get();

        if ($uid) {
            $update = $items->find($uid);
        }
        return view('pages.category', compact('src', 'uid', 'items', 'update', 'navigations'));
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
            'navigation' => 'required|nullable|exists:navigations,id',
            'title' => 'required|string|unique:categories'
        ]);

        DB::beginTransaction();

        try {
            $last_id = Category::insertGetId([
                'navigation_id' => $request->navigation,
                'title' => Str::ucfirst($request->title),
                'slug' => Common::Slug($request->title),
                'created_at' => Carbon::now()
            ]);

            Slug::insert([
                'slug' => Common::Slug($request->title),
                'type' => 'category',
                'type_id' => $last_id,
                'created_at' => Carbon::now()
            ]);

            $imageUrl = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = Common::Slug($request->title) . '_' . date('ymdish');
                $imageUrl = $this->imagePath . $imageName . '.webp';
                Common::ImageUploadSize($image, $this->width, $this->height, $imageUrl);

                Category::find($last_id)->update([
                    'image' => $imageUrl,
                ]);
            }

            DB::commit();

            flash()->option('timeout', '1500')->success('Category create successfully...');
            return Redirect::route('category.create');
        } catch (\Throwable $th) {
            DB::rollBack();
            flash()->option('timeout', '1500')->success('Failed to add category. Please try again.');
            return Redirect::route('category.create');
        }
    }

    /**
     * Update the specified category in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     *
     * @throws \Throwable
     */
    public function update(Request $request)
    {
        $request->validate([
            'navigation' => 'required|nullable|exists:navigations,id',
            'title' => 'required|string'
        ]);

        DB::beginTransaction();
        try {
            Category::find($request->id)->update([
                'navigation_id' => $request->navigation,
                'title' => Str::ucfirst($request->title),
                'slug' => Common::Slug($request->title),
            ]);

            Slug::where('type', 'category')->where('type_id', $request->id)->update([
                'slug' => Common::Slug($request->title),
            ]);

            $image = $request->file('image');
            $imageUrl = null;
            if ($request->hasFile('image')) {
                $request->file('image');
                $imageName = Common::Slug($request->title) . '_' . date('ymdish');
                $imageUrl = $this->imagePath . $imageName . '.webp';
                Common::ImageUploadSize($image, $this->width, $this->height, $imageUrl);

                Category::find($request->id)->update([
                    'image' => $imageUrl,
                ]);
            }

            DB::commit();

            flash()->option('timeout', '1500')->success('Category update successfully...');
            return Redirect::route('category.create');
        } catch (\Throwable $th) {
            DB::rollBack();
            flash()->option('timeout', '1500')->success('Failed to update category. Please try again.');
            return Redirect::route('category.create');
        }
    }

    /**
     * Toggle the status of a category.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function status(Request $request)
    {
        $id = decrypt($request->id);
        $nav = Category::findOrFail($id);
        $nav->status ^= 1;
        $nav->save();

        flash()->option('timeout', '1500')->success('Category status updated...');
        return Redirect::route('category.create');
    }

    /**
     * Delete the image associated with a category.
     *
     * @param int $id The id of the category.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function imageDelete($id)
    {
        $image = Category::find($id);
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
     * Delete a category.
     *
     * This function will delete a category by its ID. It will also delete the associated image file and slug.
     *
     * @param string $id The ID of the category to delete.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $id = decrypt($id);
        $item = Category::findOrFail($id);

        if (file_exists(public_path($item->image)))
            unlink(public_path($item->image));

        $item->delete();
        Slug::where('type', 'category')->where('type_id', $id)->delete();

        flash()->success('Category delete successfully...');
        return Redirect::route('category.create');
    }
}
