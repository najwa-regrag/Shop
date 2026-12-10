<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use GuzzleHttp\Promise\Create;
use Illuminate\Http\Request;
use Nette\Schema\Message;

class CategoryApiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category=Category::with('products')->get();
        return response()->json(Category::all(),200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $category=Category::Create($data);
        return response()->json($category,201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

        $category = Category::with('products')->find($id);
        if(!$category){
            return response()->json([
                'message'=>'category non trouve!',
                'status'=> 404
            ]);
        }
        return response()->json($category,200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $category = Category::find($id);
        if(!$category){
            return response()->json(['message'=> 'category non trouve!'],404);
        }
       $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        //dd($data);
        $category->update($data);
        return response()->json($category);


    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category=Category::find($id);
        if(!$category){
            return response()->json(['message'=> 'category non trouve!'],404);
        }
        $category->delete();
        return response()->json([
            'message'=> 'category suprimer evec succes!',200]); 
    }
}
