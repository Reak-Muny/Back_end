<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = DB::table('orders')->get();
        return response()->json($orders, 200);
    }

    public function show($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }
        return response()->json($order, 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|integer',
            'item_id' => 'required|integer',
            'qty' => 'required|integer',
            'tax' => 'required|numeric',
            'subtotal' => 'required|numeric',
            'total' => 'required|numeric',
        ]);

        $id = DB::table('orders')->insertGetId([
            'user_id' => $request->user_id,
            'item_id' => $request->item_id,
            'qty' => $request->qty,
            'tax' => $request->tax,
            'subtotal' => $request->subtotal,
            'total' => $request->total,
        ]);

        $order = DB::table('orders')->where('id', $id)->first();
        return response()->json($order, 201);
    }

    public function update(Request $request, $id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        DB::table('orders')->where('id', $id)->update($request->only(['user_id','item_id','qty','tax','subtotal','total']));
        $updatedOrder = DB::table('orders')->where('id', $id)->first();
        return response()->json($updatedOrder, 200);
    }

    public function destroy($id)
    {
        $order = DB::table('orders')->where('id', $id)->first();
        if (!$order) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        DB::table('orders')->where('id', $id)->delete();
        return response()->json(['message' => 'Order deleted'], 200);
    }
}
