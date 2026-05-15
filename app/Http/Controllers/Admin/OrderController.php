<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Alur status yang sah — Admin hanya bisa maju, tidak bisa mundur sembarangan
    private const VALID_TRANSITIONS = [
        'pending'    => ['processing', 'cancelled'],
        'processing' => ['shipped', 'cancelled'],
        'shipped'    => ['completed'],
        'completed'  => [],
        'cancelled'  => [],
        'paid'       => ['processing', 'cancelled'],
    ];

    // =====================================================
    // DAFTAR PESANAN — filter status & pencarian
    // =====================================================
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items.product', 'driver'])->latest();
        $drivers = \App\Models\User::where('role', 'driver')->get();

        // Filter status (whitelist agar tidak bisa diinjeksi)
        $allowedStatuses = ['pending', 'paid', 'processing', 'shipped', 'completed', 'cancelled'];
        if ($request->filled('status') && in_array($request->status, $allowedStatuses)) {
            $query->where('status', $request->status);
        }

        // Pencarian order_code atau nama pelanggan
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_code', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(20)->withQueryString();

        return view('admin.orders.index', compact('orders', 'drivers'));
    }

    // =====================================================
    // UPDATE STATUS PESANAN (dengan validasi alur & resi)
    // =====================================================
    public function updateStatus(Request $request, int $id)
    {
        $order = Order::findOrFail($id);

        // 1. Validasi input — status wajib dari whitelist
        $validated = $request->validate([
            'status'          => ['required', 'in:pending,paid,processing,shipped,completed,cancelled'],
            'tracking_number' => ['nullable', 'string', 'max:100', 'regex:/^[a-zA-Z0-9\s\-]+$/'],
            'driver_id'       => ['nullable', 'exists:users,id'],
        ], [
            'tracking_number.regex' => 'Nomor resi hanya boleh berisi huruf, angka, dan tanda hubung.',
        ]);

        $newStatus = $validated['status'];

        // 2. Validasi alur status — mencegah admin loncat status tidak logis
        $currentStatus = $order->status;
        $allowed       = self::VALID_TRANSITIONS[$currentStatus] ?? [];

        if ($newStatus !== $currentStatus && !in_array($newStatus, $allowed)) {
            return redirect()->back()->with('error',
                "Status tidak valid: tidak bisa mengubah dari '{$currentStatus}' ke '{$newStatus}'."
            );
        }

        // 3. Resi wajib diisi jika status berubah ke 'shipped'
        if ($newStatus === 'shipped' && empty($validated['driver_id']) && $order->delivery_method === 'delivery') {
            return redirect()->back()->with('error', 'Driver wajib dipilih saat status diubah ke "Dikirim".');
        }

        // 4. Update data
        $updateData = ['status' => $newStatus];

        if (!empty($validated['tracking_number'])) {
            $updateData['tracking_number'] = strip_tags($validated['tracking_number']);
        }
        if (!empty($validated['driver_id'])) {
            $updateData['driver_id'] = $validated['driver_id'];
        }

        $order->update($updateData);

        $statusDescriptions = [
            'pending'    => 'Menunggu pembayaran dari pelanggan.',
            'paid'       => 'Pembayaran berhasil diverifikasi.',
            'processing' => 'Pesanan sedang diproses dan dikemas.',
            'shipped'    => 'Pesanan sedang dalam pengiriman oleh kurir.',
            'completed'  => 'Pesanan telah diterima oleh pelanggan.',
            'cancelled'  => 'Pesanan dibatalkan.',
        ];

        $order->trackings()->create([
            'status' => $newStatus,
            'description' => $statusDescriptions[$newStatus] ?? "Status pesanan diperbarui ke " . ucfirst($newStatus),
        ]);

        return redirect()->back()->with('success', "Pesanan #{$order->order_code} berhasil diperbarui ke status '{$newStatus}'.");
    }
}
