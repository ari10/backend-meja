<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Food;
use App\Models\OrderItem;

class OrderController extends Controller
{
    public function open($tableId)
    {
    $order = Order::create([
        'table_id' => $tableId,
        'user_id' => auth()->id(),
        'status' => 'open'
    ]);

    return response()->json($order);
    }
    public function addItem(Request $request, $orderId)
    {
    $food = Food::findOrFail($request->food_id);

    $item = OrderItem::create([
        'order_id' => $orderId,
        'food_id' => $food->id,
        'qty' => $request->qty,
        'price' => $food->price
    ]);

    // update total
    $order = Order::find($orderId);
    $order->total += $food->price * $request->qty;
    $order->save();

    return response()->json($item);
    }
    public function show($id)
    {
    $order = Order::with('items.food')->findOrFail($id);
    return response()->json($order);
    }
    public function close($id)
    {
    $order = Order::findOrFail($id);
    $order->status = 'closed';
    $order->save();

    return response()->json(['message' => 'Order closed']);
    }
}
