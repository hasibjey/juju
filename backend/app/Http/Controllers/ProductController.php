<?php

namespace App\Http\Controllers;

use App\Helpers\Common;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductColor;
use App\Models\productGallery;
use App\Models\ProductSize;
use App\Models\Seo;
use App\Models\Size;
use App\Models\Slug;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class ProductController extends Controller
{
    protected $thumbnailPath = '/images/products/thumbnail/';
    protected $imagePath = '/images/products/gallery/';
    protected $width = 612;
    protected $height = 612;


    /**
     * Get product list with search functionality
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    function index(Request $request)
    {
        $src = $request->src ?? null;

        $items = Product::with(['category', 'brand'])->when($src, function ($q) use ($src) {
            $q->where('title', 'like', "%$src%");
        })->get();

        return view('pages.products.product', compact('src', 'items'));
    }

    /**
     * Create a product form with given data
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function create(Request $request)
    {
        $uid = $request->uid ? decrypt($request->uid) : null;
        $update = null;
        $categories = Category::select('id', 'title')->get();
        $brands = Brand::select('id', 'title')->get();
        $colors = Color::select('id', 'name')->get();
        $sizes = Size::select('id', 'title')->get();

        if ($uid)
            $update = Product::with(['gallery', 'colors', 'sizes', 'seo'])->find($uid);

        return view('pages.products.product-form', compact('update', 'categories', 'brands', 'colors', 'sizes'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     *
     * @return \Illuminate\Http\Response
     *
     * @throws \Throwable
     */
    public function store(Request $request)
    {
        DB::beginTransaction();
        try {

            $last_id = Product::insertGetId([
                'title' => $request->title,
                'slug' => Common::Slug($request->title),
                'sku' => $request->sku,
                'category_id' => $request->category,
                'brand_id' => $request->brand,
                'price' => $request->price,
                'discount' => $request->discount,
                'stock' => $request->stock,
                'stock_alert' => $request->stock_alert,
                'description' => $request->description,
                'note' => $request->note,
                'created_at' => Carbon::now()
            ]);

            $thumbnail = null;
            if ($request->hasFile('thumbnail')) {
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = Common::Slug($request->title) . '_' . date('ymdish');
                $thumbnailUrl = $this->thumbnailPath . $thumbnailName . '.webp';
                Common::ImageUploadSize($thumbnail, $this->width, $this->height, $thumbnailUrl);

                Product::find($last_id)->update([
                    'thumbnail' => $thumbnailUrl,
                ]);
            }

            if ($request->hasFile('images')) {
                $imageFiles = $request->file('images');
                foreach ($imageFiles as $key => $imageFile) {
                    $image = null;
                    $imageName = Common::Slug($request->title) . '_' . date('ymdHis') . '_' . rand(100, 999);
                    $imageUrl = $this->imagePath . $imageName . '.webp';
                    Common::ImageUploadSize($imageFile, $this->width, $this->height, $imageUrl);

                    productGallery::insert([
                        'product_id' => $last_id,
                        'image' => $imageUrl,
                        'created_at' => Carbon::now()
                    ]);
                }
            }

            if (isset($request->colors)) {
                foreach ($request->colors as $key => $color) {
                    ProductColor::insert([
                        'product_id' => $last_id,
                        'color_id' => $color,
                        'created_at' => Carbon::now()
                    ]);
                }
            }

            if (isset($request->sizes)) {
                foreach ($request->sizes as $key => $size) {
                    ProductSize::insert([
                        'product_id' => $last_id,
                        'size_id' => $size,
                        'created_at' => Carbon::now()
                    ]);
                }
            }

            Seo::insert([
                'page_identity' => $last_id,
                'tag' => $request->tag,
                'description' => $request->seo_description,
                'created_at' => Carbon::now()
            ]);

            Slug::insert([
                'slug' => Common::Slug($request->title),
                'type' => 'product',
                'type_id' => $last_id,
                'created_at' => Carbon::now()
            ]);

            DB::commit();
            flash()->option('timeout', '1500')->success('Product create successfully...');
            return Redirect::route('product.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            flash()->option('timeout', '1500')->error('Something went wrong.. Please try again!');
            return Redirect::route('product.index');
        }
    }

    /**
     * Update the specified product in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     *
     * @throws \Throwable
     */
    public function update(Request $request)
    {
        DB::beginTransaction();
        try {

            Product::find($request->id)->update([
                'title' => $request->title,
                'slug' => Common::Slug($request->title),
                'sku' => $request->sku,
                'category_id' => $request->category,
                'brand_id' => $request->brand,
                'price' => $request->price,
                'discount' => $request->discount,
                'stock' => $request->stock,
                'stock_alert' => $request->stock_alert,
                'description' => $request->description,
                'note' => $request->note,
            ]);

            $thumbnail = null;
            if ($request->hasFile('thumbnail')) {
                $thumbnail = $request->file('thumbnail');
                $thumbnailName = Common::Slug($request->title) . '_' . date('ymdish');
                $thumbnailUrl = $this->thumbnailPath . $thumbnailName . '.webp';
                Common::ImageUploadSize($thumbnail, $this->width, $this->height, $thumbnailUrl);

                Product::find($request->id)->update([
                    'thumbnail' => $thumbnailUrl,
                ]);
            }

            if ($request->hasFile('images')) {
                $imageFiles = $request->file('images');
                foreach ($imageFiles as $key => $imageFile) {
                    $image = null;
                    $imageName = Common::Slug($request->title) . '_' . date('ymdHis') . '_' . rand(100, 999);
                    $imageUrl = $this->imagePath . $imageName . '.webp';
                    Common::ImageUploadSize($imageFile, $this->width, $this->height, $imageUrl);

                    productGallery::insert([
                        'product_id' => $request->id,
                        'image' => $imageUrl,
                    ]);
                }
            }

            ProductColor::where('product_id', $request->id)->delete();
            if (isset($request->colors)) {
                foreach ($request->colors as $key => $color) {
                    ProductColor::insert([
                        'product_id' => $request->id,
                        'color_id' => $color,
                        'created_at' => Carbon::now()
                    ]);
                }
            }


            ProductSize::where('product_id', $request->id)->delete();
            if (isset($request->sizes)) {
                foreach ($request->sizes as $key => $size) {
                    ProductSize::insert([
                        'product_id' => $request->id,
                        'size_id' => $size,
                        'created_at' => Carbon::now()
                    ]);
                }
            }

            Seo::where('page_identity', $request->id)->update([
                'tag' => $request->tag,
                'description' => $request->seo_description,
                'created_at' => Carbon::now()
            ]);

            Slug::where('type', 'product')->where('type_id', $request->id)->update([
                'slug' => Common::Slug($request->title),
                'type' => 'product',
                'type_id' => $request->id,
            ]);
            DB::commit();

            flash()->option('timeout', '1500')->success('Product update successfully...');
            return Redirect::route('product.index');
        } catch (\Throwable $th) {
            DB::rollBack();
            flash()->option('timeout', '1500')->error('Opps something went wrong.. Please try again');
            return Redirect::route('product.index');
        }
    }

    /**
     * Delete thumbnail of product
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function thumbnailDestroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product) {
            if (file_exists(public_path($product->thumbnail)))
                unlink(public_path($product->thumbnail));
            $product->update([
                'thumbnail' => null
            ]);
            return response()->json(['success' => true]);
        }
    }

    /**
     * Delete a product gallery item by its ID.
     *
     * This function will delete a product gallery item by its ID. It will also delete the associated image file.
     *
     * @param int $id The ID of the product gallery item to delete.
     *
     * @return \Illuminate\Http\Response
     */
    public function galleryDestroy($id)
    {
        $product = productGallery::findOrFail($id);
        if ($product) {
            if (file_exists(public_path($product->image)))
                unlink(public_path($product->image));
            $product->delete();
            return response()->json(['success' => true]);
        }
    }

    /**
     * Delete a product by its ID.
     *
     * This function will delete a product by its ID. It will also delete the associated thumbnail, gallery items, and SEO.
     *
     * @param string $id The ID of the product to delete.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $id = decrypt($id);
        $product = Product::with(['gallery', 'seo'])->findorFail($id);

        if (file_exists(public_path($product->thumnail)))
            unlink(public_path($product->thumbnail));

        foreach ($product->gallery as $key => $image) {
            if (file_exists(public_path($image->image)))
                unlink(public_path($image->image));
        }

        $product->delete();
        $product->seo?->delete();
        Slug::where('type', 'product')->where('type_id', $id)->delete();

        flash()->option('timeout', '1500')->success('Product delete successfully...');
        return Redirect::route('product.index');
    }
}
