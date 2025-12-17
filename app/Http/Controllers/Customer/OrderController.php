<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * POST /orders
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => 'required|integer',
            'items' => 'required|array',
            'items.*.menu_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'total' => 'required|numeric|min:0',
            'address' => 'required|string|max:500',
            'phone' => 'required|string|max:15',
            'notes' => 'nullable|string|max:500',
            'payment_method' => 'required|string|in:cash,card,online',
        ]);

        $orderId = DB::transaction(function () use ($data) {
            return DB::table('orders')->insertGetId([
                'customer_id' => $data['customer_id'],
                'items' => json_encode($data['items']),
                'total' => $data['total'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'notes' => $data['notes'] ?? null,
                'payment_method' => $data['payment_method'],
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return response()->json(['id' => $orderId, 'message' => 'Order created successfully'], 201);
    }

    /**
     * PUT /orders/{id}
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'items' => 'sometimes|array',
            'items.*.menu_id' => 'required_with:items|integer',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.price' => 'required_with:items|numeric|min:0',
            'total' => 'sometimes|numeric|min:0',
            'address' => 'sometimes|string|max:500',
            'phone' => 'sometimes|string|max:15',
            'notes' => 'sometimes|nullable|string|max:500',
            'status' => 'sometimes|string|in:pending,confirmed,preparing,out_for_delivery,delivered,cancelled',
            'payment_method' => 'sometimes|string|in:cash,card,online',
        ]);

        $update = [];

        if (isset($data['items'])) {
            $update['items'] = json_encode($data['items']);
        }
        if (isset($data['total'])) {
            $update['total'] = $data['total'];
        }
        if (isset($data['address'])) {
            $update['address'] = $data['address'];
        }
        if (isset($data['phone'])) {
            $update['phone'] = $data['phone'];
        }
        if (isset($data['notes'])) {
            $update['notes'] = $data['notes'];
        }
        if (isset($data['status'])) {
            $update['status'] = $data['status'];
        }
        if (isset($data['payment_method'])) {
            $update['payment_method'] = $data['payment_method'];
        }

        if (empty($update)) {
            return response()->json(['message' => 'No updatable fields provided'], 400);
        }

        $update['updated_at'] = now();

        $affected = DB::table('orders')->where('id', $id)->update($update);

        if (! $affected) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(['id' => (int) $id, 'updated' => true]);
    }

    /**
     * DELETE /orders/{id}
     */
    public function destroy($id)
    {
        $deleted = DB::table('orders')->where('id', $id)->delete();

        if (! $deleted) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        return response()->json(['id' => (int) $id, 'deleted' => true]);
    }
}