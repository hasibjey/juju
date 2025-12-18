<?php

namespace App\Http\Controllers;

use App\Helpers\Cart;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SslCommerzPaymentController;
use App\Models\Address;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Phone;
use App\Models\Stakeholder;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class OrderController extends Controller
{
    /**
     * Validate the payment method and process order accordingly
     *
     * @param  Illuminate\Http\Request  $request
     * @return string
     */
    // public function orderConfirm(Request $request)
    // {
    //     $request->validate([
    //         'payment' => 'required'
    //     ]);

    //     $payment = $request->payment;

    //     if ($payment === 'cod') {;
    //         $invoice = $this->orderStore('cod');
    //         return Redirect::route('invoice', [encrypt($invoice)]);
    //     } else if ($payment === 'ssl') {
    //         $invoice = $this->orderStore('online');
    //         session()->put('cart.invoice', $invoice);
    //         return SslCommerzPaymentController::index();
    //     } else if ($payment === 'spay') {
    //         return 'spay';
    //     }
    // }

    /**
     * Process the order and save it to the database.
     *
     * This function will first check if the session has a cart.
     * If not, it will redirect to the home page with an error message.
     * Then it will start a database transaction and insert the order and its products.
     * If successful, it will commit the transaction and clear the cart if the payment type is COD.
     * If not successful, it will rollback the transaction and redirect to the home page with an error message.
     *
     * @param string $payment_type
     * @return string
     */
    // private function orderStore($payment_type)
    // {
    //     if (!session()->has('cart')) {
    //         flash()->error('No data found...');
    //         return Redirect::route('home');
    //     }

    //     $cart = Session()->get('cart');
    //     $invoice = $this->getInvoice();

    //     DB::beginTransaction();

    //     try {
    //         $order_id = Order::insertGetId([
    //             'user_id' => Auth::guard('web')->user()->user_id,
    //             'invoice' => $invoice,
    //             'total' => $cart['total'] ?? 0,
    //             'discount' => $cart['discount'] ?? 0,
    //             'tax' => $cart['tax'] ?? 0,
    //             'shipping' => $cart['shipping'] ?? 0,
    //             'grand_total' => ($cart['total'] - $cart['discount']) + ($cart['tax'] + $cart['shipping']) ?? 0,
    //             'payment_type' => $payment_type,
    //             'payment_status' => 'due',
    //             'status' => 'pending',
    //             'created_at' => Carbon::now()
    //         ]);

    //         foreach ($cart['items'] as $item) {
    //             OrderProduct::insert([
    //                 'order_id' => $order_id,
    //                 'p_id' => $item['p_id'],
    //                 'rate' => $item['rate'],
    //                 'qty' => $item['quantity'],
    //                 'price' => $item['price'],
    //                 'discount' => $item['discount'],
    //                 'created_at' => Carbon::now()
    //             ]);
    //         }

    //         DB::commit();
    //         flash()->success('Your order has been confirmed successfully.');

    //         if ($payment_type == 'cod')
    //             Cart::clear();

    //         return $invoice;
    //     } catch (\Throwable $th) {
    //         DB::rollBack();
    //         flash()->error('Your order could not be completed.');
    //         return $th;
    //     }
    // }


    /**
     * Get the next invoice number.
     *
     * @return int The next invoice number.
     */
    // private function getInvoice()
    // {
    //     $order = Order::latest()->first();

    //     return $order ? $order->invoice + 1 : 1;
    // }


    public function invoice($invoice)
    {
        $invoice = decrypt($invoice);
        $order = Order::where('invoice', $invoice)
            ->with([
                'customer',
                'customer.user:user_id,email',
                'customer.phone:user_id,number',
                'customer.addresses:user_id,country,division_id,district_id,upazila_id,post_code',
                'customer.addresses.division',
                'customer.addresses.district',
                'customer.addresses.upazila',
                'products.product:id,title'
            ])
            ->first();

        return view('frontend.order.invoice', compact('order'));
    }

    public function print($invoice)
    {
        $invoice = decrypt($invoice);
        $order = Order::where('invoice', $invoice)
            ->with([
                'customer',
                'customer.user:user_id,email',
                'customer.phone:user_id,number',
                'customer.addresses:user_id,country,division_id,district_id,upazila_id,post_code',
                'customer.addresses.division',
                'customer.addresses.district',
                'customer.addresses.upazila',
                'products.product:id,title'
            ])
            ->first();

        return view('frontend.order.print', compact('order'));
    }

    public function processing(Request $request)
    {
        $src = $request->src;
        $title = 'processing';

        $items = Order::where('status', $title)->with('customer:id,name', 'customer.phone:user_id,number')->when($src, function ($q) use ($src) {
            $q->where('invoice', 'like', "%$src%");
        })
            ->select('id', 'user_id', 'invoice', 'grand_total', 'payment_status', 'status', 'created_at')
            ->orderBy('created_at', 'DESC')
            ->get();


        return view('pages.order.order', compact('items', 'title'));
    }

    public function ondelivery(Request $request)
    {
        $src = $request->src;
        $title = 'ondelivery';

        $items = Order::where('status', $title)->with('customer:id,name', 'customer.phone:user_id,number')->when($src, function ($q) use ($src) {
            $q->where('invoice', 'like', "%$src%");
        })
            ->select('id', 'user_id', 'invoice', 'grand_total', 'payment_status', 'status', 'created_at')
            ->orderBy('created_at', 'DESC')
            ->get();


        return view('pages.order.order', compact('items', 'title'));
    }

    public function success(Request $request)
    {
        $src = $request->src;
        $title = 'success';

        $items = Order::where('status', $title)->with('customer:id,name', 'customer.phone:user_id,number')->when($src, function ($q) use ($src) {
            $q->where('invoice', 'like', "%$src%");
        })
            ->select('id', 'user_id', 'invoice', 'grand_total', 'payment_status', 'status', 'created_at')
            ->orderBy('created_at', 'DESC')
            ->get();


        return view('pages.order.order', compact('items', 'title'));
    }

    public function cancle(Request $request)
    {
        $src = $request->src;
        $title = 'cancle';

        $items = Order::where('status', $title)->with('customer:id,name', 'customer.phone:user_id,number')->when($src, function ($q) use ($src) {
            $q->where('invoice', 'like', "%$src%");
        })
            ->select('id', 'user_id', 'invoice', 'grand_total', 'payment_status', 'status', 'created_at')
            ->orderBy('created_at', 'DESC')
            ->get();


        return view('pages.order.order', compact('items', 'title'));
    }

    public function pending(Request $request)
    {
        $src = $request->src;
        $title = 'pending';

        $items = Order::where('status', $title)->with('customer:id,name', 'customer.phone:user_id,number')->when($src, function ($q) use ($src) {
            $q->where('invoice', 'like', "%$src%");
        })
            ->select('id', 'user_id', 'invoice', 'grand_total', 'payment_status', 'status', 'created_at')
            ->orderBy('created_at', 'DESC')
            ->get();


        return view('pages.order.order', compact('items', 'title'));
    }


    public function status(Request $request)
    {
        try {
            $order = Order::findOrFail($request->id);
            $order->status = $request->status;
            $order->save();

            flash()->success('Order status update successfully...');
            return Redirect::back();
        } catch (\Throwable $th) {
            flash()->success('Something went wrong. Please try again..');
            return Redirect::back();
        }
    }

    public function invoiceView($invoice)
    {
        $invoice = decrypt($invoice);
        $order = Order::where('invoice', $invoice)
            ->with([
                'customer',
                'customer.user:user_id,email',
                'customer.phone:user_id,number',
                'customer.addresses:user_id,country,division_id,district_id,upazila_id,post_code',
                'customer.addresses.division',
                'customer.addresses.district',
                'customer.addresses.upazila',
                'products.product:id,title'
            ])
            ->first();

        return view('admin.pages.order.invoice', compact('order'));
    }
}
