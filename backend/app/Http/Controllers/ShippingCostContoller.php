<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Division;
use App\Models\ShippingCost;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class ShippingCostContoller extends Controller
{
    /**
     * Index of shipping cost page
     *
     * @param  Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $update = null;
        $uid = $request->uid ? decrypt($request->uid) : null;

        if ($uid) {
            $update = ShippingCost::select('id', 'division_id', 'cost')->find($uid);
        }

        $items = ShippingCost::with('division:id,name')->get();

        $divisions = Division::select('id', 'name')->get();
        return view('pages.shipping_cost', compact('items', 'update', 'divisions'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'division' => 'required|numeric|unique:shipping_costs,division_id',
            'cost' => 'required|numeric'
        ]);

        ShippingCost::insert([
            'division_id' => $request->division,
            'cost' => $request->cost,
            'created_at' => Carbon::now()
        ]);

        flash()->option('timeout', '1500')->success('Shopping cost add successfully...');
        return Redirect::route('shipping.cost.index');
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     * @return \Illuminate\Http\Response
     */
    /**
     * Validate the request
     * Update the shipping cost record
     * Flash a success message
     * Redirect to the admin shipping cost list page
     */
    public function update(Request $request)
    {
        $request->validate([
            'division' => 'required|numeric',
            'cost' => 'required|numeric'
        ]);

        ShippingCost::find($request->id)->update([
            'division_id' => $request->division,
            'cost' => $request->cost,
        ]);

        flash()->option('timeout', '1500')->success('Shopping cost updated successfully...');
        return Redirect::route('shipping.cost.index');
    }
}
