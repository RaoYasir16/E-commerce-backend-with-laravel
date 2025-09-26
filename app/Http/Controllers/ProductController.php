<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class ProductController extends Controller
{


    //Get all products with categorys
    public function index()
    {
        $products = Product::with('category')->get();
        if ($products->isEmpty()) {
            return response()->json([
                'message' => 'Record not found'
            ], 404);
        }

        return response()->json([
            'products' => $products
        ], 200);
    }


    // Get single product
    public function singleProduct($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'message' => 'Product not found'
            ], 404);
        }

        return response()->json([
            'porduct' => $product
        ], 200);
    }



    // Create Product 
    public function addProduct(Request $request)
    {
        $request->validate([
            'name' => 'required | string',
            'description' => 'nullable | string',
            'price' => 'required | numeric',
            'stock' => 'required | numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->File('image')->store('products', 'public');
        }

        $product = Product::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $path,
        ]);

        return response()->json([
            'product' => $product
        ], 201);
    }

    // Update Product
    public function updateProduct(Request $request, $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        if ($product->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $updated = Validator::make($request->all(), [
            'name'        => 'required|string',
            'description' => 'nullable|string',
            'price'       => 'required|numeric',
            'stock'       => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($updated->fails()) {
            return response()->json([
                'status' => false,
                'error'  => $updated->errors()->first()
            ], 422);
        }

        try {
            $data = $updated->validated();

            // image update handle karo
            if ($request->hasFile('image')) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $data['image'] = $request->file('image')->store('products', 'public');
            }

            $product->update($data);

            return response()->json([
                'status'  => true,
                'message' => 'Product updated successfully',
                'product' => $product
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    // Delete Product
    public function deleteProduct($id)
    {
        try{
            $product = Product::find($id);

            if (!$product) {
                return response()->json([
                    'message' => 'Product not found'
                ], 404);
            }
    
            if ($product->user_id !== Auth::id()) {
                return response()->json([
                    'message' => 'Unauthorized'
                ], 403);
            }
    
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
    
            $product->delete();
    
            return response()->json([
                'message' => 'Product deleted successfully'
            ], 200);
        }catch(\Exception $e){
            return response()->json([
                'status'=>false,
                'message'=>$e->getMessage(),
            ]);
        }
    }

    
}
