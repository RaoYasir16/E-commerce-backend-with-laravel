<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{

    // Get All orders {Admin}
    public function index()
    {
        try {

            $orders = Order::with(['product', 'user']);
            if ($orders->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No record found',
                ], 404);
            }


            return response()->json([
                'Orders' => $orders
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Get our all orders {Resallers}
    public function resellerOrders()
    {
        $resellerId = Auth::id();
        try {

            $orders = Order::with(['product', 'user'])->whereHas('product', function ($query) use ($resellerId) {
                $query->where('user_id', $resellerId);
            })->get();

            if ($orders->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'No recort found'
                ], 404);
            }
            return response()->json([
                'status' => true,
                'order' => $orders,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    // change status cancel or shipping {Resellers}
    public function changeStatus(Request $request)
    {
        try {

            $order = Order::find($request->id);
            if (!$order) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            $product = Product::find($order->product_id);
            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found'
                ]);
            }

            if ($product->user_id != Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not allowed to change status for this order',
                ], 403);
            }

            if ($request->status !== 'shipping') {
                return response()->json([
                    'status' => false,
                    'message' => 'You can only change the status to shipping'
                ], 403);
            }

            if ($order->status !== 'pending') {
                return response()->json([
                    'status' => false,
                    'message' => 'You can only chage the status to shipping if current status is pending'
                ], 403);
            }

            $order->status = 'shipping';
            $order->save();

            return response()->json([
                'status' => true,
                'message' => "Order status change to `{$order->status}`",
                'order' => $order,
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    // Get own Orders {Users}
    public function userOrders()
    {
        try {

            $orders = Order::with('product')->where('user_id', Auth::id())->get();
            if ($orders->isEmpty()) {
                return response()->json([
                    'status' => false,
                    'message' => 'Record not found',
                ], 404);
            }

            return response()->json([
                'orders' => $orders,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Place Order {User}
    public function placeOrder(Request $request)
    {
        try {
            $cart = Cart::find($request->id);
            if (!$cart) {
                return response()->json([
                    'status' => false,
                    'message' => 'cart not found',
                ], 404);
            }

            $product = Product::find($cart->product_id);
            if (!$product) {
                return response()->json([
                    'status' => false,
                    'message' => 'Product not found',
                ], 404);
            }

            if ($product->stock < $cart->quentity) {
                return response()->json([
                    'status' => false,
                    'message' => 'Not enugh stock'
                ]);
            }

            $total = $product->price * $cart->quentity;

            $order = Order::create([
                'user_id' => Auth::id(),
                'product_id' => $product->id,
                'quantity' => $cart->quentity,
                'price' => $product->price,
                'total' => $total,
            ]);

            $cart->delete();

            // update Stock in product tabel
            $product->stock -= $cart->quantity;
            $product->save();

            return response()->json([
                'status' => true,
                'message' => 'Order place successfylly',
                'order' => $order,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // cancel the order {User}
    public function cancelOrder(Request $request)
    {
        try {
            $order = Order::find($request->id);
            if (!$order) {
                return response()->json([
                    'status' => false,
                    'message' => 'Order not found',
                ], 404);
            }

            if ($order->user_id !== Auth::id()) {
                return response()->json([
                    'status' => false,
                    'message' => 'You are not allowed to update this order'
                ], 400);
            }

            // Cancel
            if ($request->status === 'cancel') {
                if ($order->status !== 'pending') {
                    return response()->json([
                        'status' => false,
                        'message' => "You can't cancel this order because status is '{$order->status}'",
                    ], 400);
                }
                $order->status = 'cancel';
                $order->save();
            }

            // Complete
            elseif ($request->status === 'complete') {
                if ($order->status !== 'shipping') {
                    return response()->json([
                        'status' => false,
                        'message' => "You can't change the status to complete because current status is '{$order->status}'"
                    ], 400);
                }
                $order->status = 'complete';
                $order->save();
            }

            // Wrong input
            else {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid status. Allowed: cancel or complete'
                ], 400);
            }

            return response()->json([
                'status' => true,
                'message' => "Your order status changed to '{$order->status}'",
                'order'  => $order
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
