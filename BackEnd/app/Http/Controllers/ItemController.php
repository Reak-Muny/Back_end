<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ItemController extends Controller
{
    // Get all items
    public function index()
    {
        $items = DB::table('items')->get();
        return response()->json($items);
    }

    // Get single item
    public function show($id)
    {
        $item = DB::table('items')->where('id', $id)->first();
        if(!$item){
            return response()->json(['message' => 'Item not found'], 404);
        }
        return response()->json($item);
    }

    // Add new item
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'description' => 'required|string',
            'image' => 'required|file|image|mimes:jpg,jpeg,png|max:2048',
            'price' => 'required|numeric'
        ]);

        $imagePath = $request->file('image')->store('items', 'public');

        DB::table('items')->insert([
            'name' => $request->name,
            'model' => $request->model,
            'description' => $request->description,
            'image' => $imagePath,
            'price' => $request->price,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json(['message' => 'Item added successfully']);
    }

    // Update item
    public function update(Request $request, $id)
    {
        $item = DB::table('items')->where('id', $id)->first();
        if (!$item) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $data = [
            'name' => $request->name ?? $item->name,
            'model' => $request->model ?? $item->model,
            'description' => $request->description ?? $item->description,
            'price' => $request->price ?? $item->price,
            'updated_at' => now(),
        ];

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
            $data['image'] = $imagePath;
        }

        DB::table('items')->where('id', $id)->update($data);

        return response()->json(['message' => 'Item updated successfully']);
    }

    // Delete item
    public function destroy($id)
    {
        $item = DB::table('items')->where('id', $id)->first();
        if(!$item){
            return response()->json(['message' => 'Item not found'], 404);
        }

        DB::table('items')->where('id', $id)->delete();
        return response()->json(['message' => 'Item deleted successfully']);
    }
}
