<?php

namespace App\Http\Controllers;

use App\Models\Minuman;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
   public function makeOrder(Request $request)
    {
        $minuman = Minuman::findOrFail($request->minuman_id);

        Order::create([
            'user_id' => auth()->id(),
            'minuman_id' => $minuman->id,
            'qty' => $request->qty,
            'total_price' => $minuman->price * $request->qty,
            'payment' => $request->payment,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Order berhasil dibuat!');
    }

    public function getOrders()
    {
        $orders = Order::with('minuman')->where('user_id', auth()->id())->get();
        return view('landing.orders', compact('orders'));
    }

}
