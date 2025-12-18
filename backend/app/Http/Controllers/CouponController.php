<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Stakeholder;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

use function Flasher\Prime\flash;

class CouponController extends Controller
{

    public function index(Request $request)
    {
        $items = Coupon::get();
        return view('pages.coupon.coupon', compact('items'));
    }

    /**
     * Create a new coupon
     *
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function create(Request $request)
    {
        $update = null;
        $uid = $request->uid ? decrypt($request->uid) : null;
        if ($uid)
            $update = Coupon::find($uid);

        $customers = User::where('role', 'user')->get();
        $customers->prepend((object)['id' => 0, 'name' => 'All']);
        $discountType = [
            ['id' => 'percentage', 'title' => 'Percentage'],
            ['id' => 'fixed', 'title' => 'Fixed'],
            ['id' => 'free_shipping', 'title' => 'Free_Shipping'],
        ];

        return view('pages.coupon.coupon-form', compact('customers', 'update', 'discountType'));
    }

    /**
     * Store a newly created coupon in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer' => 'required',
            'code' => 'required|string|max:5|unique:coupons,code',
            'discount_type' => 'required',
            'discount_amount' => 'required|numeric',
            'min_order' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);

        Coupon::insert([
            'stakeholder' => $request->customer,
            'code' => $request->code,
            'type' => $request->discount_type,
            'value' => $request->discount_amount,
            'min_order' => $request->min_order,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'created_at' => Carbon::now()
        ]);

        flash()->option('timeout', '1500')->success('Coupoin add successfully...');
        return Redirect::route('coupon.index');
    }

    /**
     * Update the specified resource in storage.
     *
     * Validate the request, find the coupon by id, update the coupon information, flash a success message and redirect to the admin coupon list page.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request)
    {
        $request->validate([
            'customer' => 'required',
            'code' => 'required|string|max:5',
            'discount_type' => 'required',
            'discount_amount' => 'required|numeric',
            'min_order' => 'required|numeric',
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);

        Coupon::find($request->id)->update([
            'stakeholder' => $request->customer,
            'type' => $request->discount_type,
            'value' => $request->discount_amount,
            'min_order' => $request->min_order,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'created_at' => Carbon::now()
        ]);

        flash()->option('timeout', '1500')->success('Coupoin updated successfully...');
        return Redirect::route('coupon.index');
    }

    /**
     * Toggle the status of a coupon.
     *
     * @param Request $request
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function status(Request $request)
    {
        $id = decrypt($request->id);
        $nav = Coupon::findOrFail($id);
        $nav->status ^= 1;
        $nav->save();

        flash()->option('timeout', '1500')->success('Coupon status updated...');
        return Redirect::route('coupon.index');
    }

    /**
     * Delete a coupon by its ID.
     *
     * Find the coupon by its ID and delete it, flash a success message and redirect to the admin coupon list page.
     *
     * @param int $id The ID of the coupon to delete.
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy($id)
    {
        $id = decrypt($id);
        Coupon::find($id)->delete();

        flash()->option('timeout', '1500')->success('Coupon deleted successfully...');
        return Redirect::route('coupon.index');
    }
}
