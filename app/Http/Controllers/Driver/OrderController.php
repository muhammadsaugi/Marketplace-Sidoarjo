<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('driver_id', Auth::id())
            ->whereIn('status', ['shipped', 'completed'])
            ->latest()
            ->paginate(10);
            
        return view('driver.dashboard', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::where('id', $id)
            ->where('driver_id', Auth::id())
            ->firstOrFail();
            
        return view('driver.show', compact('order'));
    }

    public function updateLocation(Request $request, $id)
    {
        $order = Order::where('id', $id)
            ->where('driver_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $order->update([
            'delivery_lat' => $request->lat,
            'delivery_lng' => $request->lng,
        ]);

        return response()->json(['success' => true]);
    }

    public function complete(Request $request, $id)
    {
        $order = Order::where('id', $id)
            ->where('driver_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'photo' => 'required|image|max:2048',
        ]);

        $path = $request->file('photo')->store('delivery_photos', 'public');

        $order->update([
            'status' => 'completed',
            'delivery_photo' => $path,
        ]);

        $order->trackings()->create([
            'status' => 'completed',
            'description' => "Pesanan telah sampai di tujuan dan diterima dengan baik oleh pelanggan. (Kurir: " . Auth::user()->name . ")",
            'photo' => $path,
        ]);

        return redirect()->route('driver.dashboard')->with('success', 'Pesanan berhasil diselesaikan.');
    }
}
