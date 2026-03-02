<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Food;
use App\Models\OrderItem;
use App\Models\Table;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function open($tableId)
{
    // CEK DULU ADA ORDER YANG MASIH OPEN
    $existing = Order::where('table_id', $tableId)
        ->where('status', 'open')
        ->first();

    if ($existing) {
        return response()->json($existing);
    }

    // BUAT ORDER BARU
    $order = Order::create([
        'table_id' => $tableId,
        'user_id' => auth()->id(),
        'status' => 'open',
        'total' => 0
    ]);

    // UPDATE STATUS MEJA
    \App\Models\Table::where('id', $tableId)->update([
        'status' => 'occupied'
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

    $order->update([
        'status' => 'closed'
    ]);

    // BALIKIN MEJA JADI AVAILABLE
    Table::where('id', $order->table_id)->update([
        'status' => 'available'
    ]);

    return response()->json(['message' => 'Order selesai']);
    }

    public function process($id)
    {
    $order = Order::findOrFail($id);

    // ubah status jadi processing (kitchen)
    $order->update([
        'status' => 'process'
    ]);

    return response()->json([
        'message' => 'Order dikirim ke kitchen'
    ]);
    }

    public function byTable($tableId)
    {
    $order = Order::where('table_id', $tableId)
        ->where('status', 'open')
        ->with('items.food')
        ->first();

    return response()->json($order);
    }

    public function history()
    {
    $orders = Order::orderByRaw("
        CASE 
            WHEN status = 'open' THEN 0
            WHEN status = 'closed' THEN 1
        END
    ")
    ->latest()
    ->get();

    return response()->json($orders);
    }

     public function historyopen()
    {
    $orders = Order::where('status', 'open')
            ->latest()
            ->take(10) // ambil 10 terakhir
            ->get();

        return response()->json($orders);
    }
    public function destroy($id)
    {
    $order = Order::findOrFail($id);
    $order->delete();

    return response()->json([
        'message' => 'Order berhasil dihapus'
    ]);
    }
    public function update($id, Request $request)
    {
    $order = Order::findOrFail($id);

    $order->update([
        'table_id' => $request->table_id,
        'status' => $request->status
    ]);

    return response()->json([
        'message' => 'Order berhasil diupdate',
        'data' => $order
    ]);
    }
    public function receipt($id)
    {
    try {
        $order = Order::with(['items.food', 'user'])->find($id);

        if (!$order) {
            return response()->json([
                'message' => 'Order tidak ditemukan'
            ], 404);
        }

        //  GROUP ITEM (gabung item sama)
        $groupedItems = $order->items->groupBy('food_id')->map(function ($items) {
            return [
                'name' => $items->first()->food->name ?? 'Menu tidak ditemukan',
                'qty' => $items->sum('qty'),
                'price' => $items->first()->price ?? 0,
                'total' => $items->sum(function ($i) {
                    return $i->qty * $i->price;
                }),
            ];
        });

        //  LOAD PDF
        $pdf = Pdf::loadView('receipt', [
            'order' => $order,
            'items' => $groupedItems
        ]);

        return $pdf->stream('receipt-'.$order->id.'.pdf');

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Gagal generate receipt',
            'error' => $e->getMessage()
        ], 500);
    }
    }
}
