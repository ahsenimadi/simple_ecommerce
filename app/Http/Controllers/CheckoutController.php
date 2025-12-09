<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Exception;

class CheckoutController extends Controller
{
    public function checkout()
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to continue your checkout.');
        }
        $cart = session()->get('cart', []);
        
        if (!$cart) {
            return back()->with('error', 'Cart is empty.');
        }

        DB::beginTransaction();

        try {
            $total = 0;

            foreach ($cart as $id => $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Create order
            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $total
            ]);

            // Create order items and reduce stock
            foreach ($cart as $id => $item) {
                $product = Product::find($id);

                if ($product->stock < $item['quantity']) {
                    throw new Exception("Not enough stock for {$product->name}");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);

                // reduce stock
                $product->decreaseStock($item['quantity']);
            }

            DB::commit();
            session()->forget('cart');

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Order placed successfully.');

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');
        return view('orders.show', compact('order'));
    }
}
