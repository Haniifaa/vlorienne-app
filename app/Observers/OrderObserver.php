<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\CashIn;

class OrderObserver
{
    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    { 
        $userId = null;
        if ($order->account_id) {
            $account = \App\Models\Account::find($order->account_id);
            $userId = $account?->user_id;
        }
        if (!$userId) {
            $userId = auth()->id();
        }
        if ($order->total_harga && $order->total_harga > 0 && $order->status !== 'cancelled') {
            CashIn::create([
                'order_id' => $order->id,
                'description' => "Pembayaran pesanan dari {$order->nama_pemesan} - {$order->pesanan}",
                'date' => $order->tanggal_pengambilan ?? now(),
                'amount' => $order->total_harga,
                'account_id' => $order->account_id,
                'user_id' => $userId,
            ]);
        }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        $userId = null;
        if ($order->account_id) {
            $account = \App\Models\Account::find($order->account_id);
            $userId = $account?->user_id;
        }
        if (!$userId) {
            $userId = auth()->id();
        }
        $cashIn = CashIn::where('order_id', $order->id)->first();
        // Update cash in jika ada perubahan total_harga, tanggal, account_id, atau pesanan
        if ($order->isDirty(['total_harga','tanggal_pengambilan','account_id','pesanan','nama_pemesan']) && $order->total_harga > 0) {
            if ($cashIn) {
                $cashIn->update([
                    'amount' => $order->total_harga,
                    'description' => "Pembayaran pesanan dari {$order->nama_pemesan} - {$order->pesanan}",
                    'date' => $order->tanggal_pengambilan ?? $cashIn->date,
                    'account_id' => $order->account_id,
                    'user_id' => $userId,
                ]);
            } else {
                CashIn::create([
                    'order_id' => $order->id,
                    'description' => "Pembayaran pesanan dari {$order->nama_pemesan} - {$order->pesanan}",
                    'date' => $order->tanggal_pengambilan ?? now(),
                    'amount' => $order->total_harga,
                    'account_id' => $order->account_id,
                    'user_id' => $userId,
                ]);
            }
        }
        if ($order->isDirty('status') && $order->status === 'cancelled') {
            CashIn::where('order_id', $order->id)->delete();
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        // Hapus cash in yang terkait dengan order
        CashIn::where('order_id', $order->id)->delete();
    }
}
