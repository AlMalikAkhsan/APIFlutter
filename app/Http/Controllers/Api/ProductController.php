<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(){
        $product = Product::latest()->get();
        $res = [
            'status' => true,
            'message' => 'Product list',
            'data' => $product
        ];
        return response()->json($res, 200);
    }    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $product = new Product;
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');        
            $product->image = $path;
        }
        $product->save();

        $res = [
            'status' => true,
            'message' => 'Product created successfully',
            'data' => $product
        ];
        return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'message' => 'Data not found'
            ], 404);
        }
        $res = [
            'status' => true,
            'message' => 'Product details',
            'data' => $product
        ];
        return response()->json($res, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
        ]);

        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'message' => 'Data not found'
            ], 404);
        }

        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);

                $path = $request->file('image')->store('products', 'public');
                $product->image = $path;
            }            
        }
        $product->save();

        $res = [
            'status' => true,
            'message' => 'Product updated successfully',
            'data' => $product
        ];
        return response()->json($res, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id);
        if (!$product) {
            return response()->json([
                'message' => 'Data not found'
            ], 404);
        }

        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();
        $res = [
            'status' => true,
            'message' => 'Product deleted successfully',
        ];
        return response()->json($res, 200);
    }
}
