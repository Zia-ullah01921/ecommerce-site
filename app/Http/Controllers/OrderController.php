<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Mail\OrderConfirmedMail;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    public function showBuyForm($id)
    {
        $product = Product::findOrFail($id);
        return view('order', compact('product'));
    }

    public function buyNow(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'product_name'    => 'required|string',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:255',
        ]);

      $order = new Order();
    $order->product_id = $product->id;
    $order->product_name = $request->product_name;
    $order->customer_name = $request->customer_name;
    $order->customer_email = $request->customer_email;
    $order->customer_phone = $request->customer_phone;
    $order->customer_address = $request->customer_address;
    $order->status = 'pending';
    $order->save();

    // Email send
    Mail::to($request->customer_email)->send(new OrderConfirmedMail($order));

    return redirect('/')->with('success', '🎉 Your order has been placed successfully! A confirmation email has been sent.');
    }

    // yaha se order admin panal me fetch hu raha ha 

    public function fetchOrder(){
        // Database se saare products fetch karo
        $orders = Order::all(); 

        // Blade view me bhejo
        return view('order_list', compact('orders'));
    }
// yaha se age status ju panding hu ga use diverded kerne ke leye ha 
    public function markDelivered($id){
        $order = Order::find($id);
        $order->status = 'delivered';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as delivered!');
    }

    // ya cart ke letye ha ok 
    public function cart($id){
        $order = Order::find($id);
        $order->status = 'delivered';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as delivered!');
    }
}
