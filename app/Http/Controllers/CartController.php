<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CartController extends Controller
{

    // Get all carts
    public function index()
    {
        $cart = Cart::with('product')->where('user_id', Auth::id())->get();
        if ($cart->isEmpty()) {
            return response()->json([
                'message' => 'Record not found'
            ], 404);
        }

        return response()->json([
            'cart' => $cart,
        ], 200);
    }


    // Get own Cart
    public function OwnCart(Request $request)
    {
        try {
            $cart = Cart::with('produt')->where('user_id', Auth::id())->get();
            if ($cart->isEmpty()) {
                return response()->json([
                    'message' => 'Record not found'
                ], 404);
            }

            return response()->json([
                'cart' => $cart
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }


    // Get only Reseller's Cart
    public function ResellerCart(Request $request)
    {
        try {
            $resellerId = Auth::id();
            $carts = Cart::with(['product', 'user'])->whereHas('product', function ($query) use ($resellerId) {
                $query->where('user_id', $resellerId);
            })->get();

            if ($carts->isEmpty()) {
                return response()->json([
                    'status' => 'No cart found for your products'
                ], 404);
            }

            return response()->json([
                'status' => true,
                'carts' => $carts,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ]);
        }
    }

    // Add to Cart
    public function AddCart(Request $request)
    {

        $validate = Validator::make($request->all(), [
            'product_id' => 'required|exists:products,id',
            'quentity'   => 'required|integer|min:1',
        ]);

        if ($validate->fails()) {
            return response()->json([
                'status' => false,
                'error'  => $validate->errors()->first(),
            ], 422);
        }

        Log::info('Requst:' . $request->quentity);

        try {
            $product = Product::find($request->product_id);
            if ($product->stock < $request->quentity) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Stock not available',
                ], 403);
            }
            // Log::info('product' . $product);
            // check if product already exists in cart
            $cart = Cart::where('user_id', Auth::id())
                ->where('product_id', $request->product_id)
                ->first();

            if ($cart) {
                // Log::info('cart'.$cart);
                $newQuentity = $cart->quentity + $request->quentity;

                if ($product->stock < $newQuentity) {
                    return response()->json([
                        'status'  => false,
                        'message' => 'Not enough stock to add more quentity',
                    ], 403);
                }

                $cart->quentity = $newQuentity;
                $cart->save();
                $cart->refresh();
            } else {
                // naya product cart me add kar do
                // $cart =new Cart();
                //     $cart->user_id  = Auth::id();
                //     $cart->product_id = $request->product_id;
                //     $cart->quentity  = $request->quentity;
                //     $cart->save();

                $cart = Cart::create([
                    'user_id' => Auth::id(),
                    'product_id' => $request->product_id,
                    'quentity' => $request->quentity,
                ]);
            }

            return response()->json([
                'status'  => true,
                'message' => 'Added to cart successfully',
                'cart'    => $cart,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    // Remove To cart
    public function RemoveCart($id)
    {
        try {
            $cart = Cart::find($id);
            if (!$cart) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Cart not found'
                ], 404);
            }

            if ($cart->user_id !== Auth::id()) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized action'
                ], 403);
            }

            $cart->delete();
            return response()->json([
                'message' => 'Cart deleted successfylly',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
