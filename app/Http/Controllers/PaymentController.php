<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PaymentController extends Controller
{
    /**
     * Tampilkan halaman pembayaran (Snap Popup Trigger)
     */
    public function show($id)
    {
        $order = Order::with('items')->findOrFail($id);

        // Validasi kepemilikan (Opsional, pastikan user yang login adalah pemilik order)
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        // Jika sudah lunas atau dibatalkan, jangan lanjut
        if ($order->status !== 'pending') {
            return redirect()->route('orders.detail', $order->id)
                ->with('info', 'Pesanan ini sudah diproses atau dibatalkan.');
        }

        // Konfigurasi Midtrans
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = config('services.midtrans.is_sanitized');
        Config::$is3ds = config('services.midtrans.is_3ds');
        
        // Fix bug SDK Midtrans: Config::$curlOptions HARUS memiliki key CURLOPT_HTTPHEADER
        // atau SDK akan melempar error "Undefined array key 10023" (10023 = nilai CURLOPT_HTTPHEADER)
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [],  // Wajib ada untuk menghindari bug SDK
        ];

        if (!Config::$serverKey) {
            return redirect()->route('orders.detail', $order->id)
                ->with('error', 'Konfigurasi Midtrans gagal: Server Key tidak ditemukan. Pastikan sudah diatur di file .env');
        }

        // Buat snap token jika belum ada atau kadaluarsa
        if (!$order->midtrans_token) {
            $params = [
                'transaction_details' => [
                    'order_id' => $order->order_code . '-' . time(),
                    'gross_amount' => (int) $order->total_amount,
                ],
                // Kita kirim data minimal dulu untuk memastikan transaksi berhasil terbuat
                'customer_details' => [
                    'first_name' => $order->customer_name,
                    'email'      => $order->customer_email ?? 'customer@example.com',
                ],
            ];

            try {
                $snapToken = Snap::getSnapToken($params);
                $order->update([
                    'midtrans_token'    => $snapToken,
                    'midtrans_order_id' => $params['transaction_details']['order_id'],
                ]);
            } catch (\Exception $e) {
                \Log::error('Midtrans Error: ' . $e->getMessage(), ['params' => $params]);
                
                return redirect()->route('orders.detail', $order->id)
                    ->with('error', 'Gagal terhubung ke pembayaran: ' . $e->getMessage());
            }
        }

        return view('payment.show', compact('order'));
    }

    /**
     * Handle Midtrans Webhook Notification
     */
    public function callback(Request $request)
    {
        // Log semua request masuk dari Midtrans untuk debugging
        \Log::info('Midtrans Webhook Diterima', [
            'body' => $request->all(),
            'headers' => $request->headers->all(),
        ]);

        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$curlOptions = [
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HTTPHEADER     => [],
        ];

        // Ambil data langsung dari body request (lebih andal dari class Notification)
        $payload = $request->all();

        // Fallback: coba pakai Notification class jika body kosong
        if (empty($payload)) {
            try {
                $notification = new Notification();
                $payload = [
                    'transaction_status' => $notification->transaction_status,
                    'payment_type'       => $notification->payment_type,
                    'order_id'           => $notification->order_id,
                    'fraud_status'       => $notification->fraud_status,
                ];
            } catch (\Exception $e) {
                \Log::error('Midtrans Notification Error: ' . $e->getMessage());
                return response()->json(['message' => 'Invalid notification'], 400);
            }
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $paymentType       = $payload['payment_type'] ?? null;
        $orderId           = $payload['order_id'] ?? null;
        $fraudStatus       = $payload['fraud_status'] ?? null;

        \Log::info('Midtrans Webhook Data', compact('transactionStatus', 'paymentType', 'orderId', 'fraudStatus'));

        if (!$orderId) {
            return response()->json(['message' => 'Order ID missing'], 400);
        }

        $order = Order::where('midtrans_order_id', $orderId)->first();

        if (!$order) {
            \Log::warning('Midtrans Webhook: Order tidak ditemukan', ['order_id' => $orderId]);
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($transactionStatus === 'capture') {
            if ($paymentType === 'credit_card') {
                if ($fraudStatus === 'challenge') {
                    $order->update(['status' => 'pending']);
                } else {
                    $order->update([
                        'status'         => 'paid',
                        'paid_at'        => now(),
                        'payment_method' => $paymentType,
                    ]);
                }
            }
        } elseif ($transactionStatus === 'settlement') {
            $order->update([
                'status'         => 'paid',
                'paid_at'        => now(),
                'payment_method' => $paymentType,
            ]);
        } elseif ($transactionStatus === 'pending') {
            $order->update(['status' => 'pending']);
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $order->update(['status' => 'cancelled']);
        }

        \Log::info('Midtrans Webhook: Status order diupdate', [
            'order_code' => $order->order_code,
            'new_status' => $order->fresh()->status,
        ]);

        return response()->json(['message' => 'OK']);
    }
}
