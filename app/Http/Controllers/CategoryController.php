<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{

    //Get all categorys
    public function getCategorys(Request $request)
    {
        $categorys = Category::all();

        if($categorys->isEmpty()){
            return response()->json([
                'message'=>'No record found'
            ],404);
        }

        return response()->json(['category'=>$categorys],200);
    }


    
    // Get Single Category
    public function getSingleCategory(Request $request, $id)
    {
        $existCategory = Category::find($id);
    
        if (!$existCategory) {
            return response()->json([
                'message' => 'Category not found',
            ], 404);
        }
    
        return response()->json([
            'category' => $existCategory
        ], 200);
    }

    // Create category
    public function createCategory(Request $request)
    {
        $validate = $request->validate([
            'name'=>'required | string',
            'description' => 'string',
        ]);

        $existCategory = Category::where('name',$request->name)->exists();

        if($existCategory){
            return response()->json([
                'message'=>'Category already exist',
            ],403);
        }

        $category = Category::create($validate);

        return response()->json([
            'message'=>'Category created',
            'category'=>$category,
        ],201);
    }


    // Update Category
    public function updateCategory(Request $request,$id)
    {
        $validate = $request->validate([
            'name'=>'string',
            'description'=>'string',
        ]);

        $existCategory = Category::find($id);
        if(!$existCategory){
            return response()->json([
                'message'=>'Category not found'
            ],404);
        }

        $existCategory->update($validate);

        return response()->json([
            'message'=>'Category update successfylly',
            'category'=>$existCategory,
        ],200);
    }


    // Delete Category
    public function deleteCategory(Request $request,$id)
    {
        $existCategory = Category::find($id);
        if(!$existCategory){
            return response()->json([
                'message'=>'Category not found',
            ],404);
        }

        $existCategory->delete();

        return response()->json([
            'message'=>'Category Delete successfylly',
        ],200);
    }


}


