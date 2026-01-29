<?php

namespace App\Observers;

use App\Models\CashIn;
use App\Models\AccountTransaction;

class CashInObserver
{
    public function created(CashIn $cashIn): void
    {
        if ($cashIn->account_id) {
            AccountTransaction::create([
                'account_id' => $cashIn->account_id,
                'order_id' => $cashIn->order_id,
                'type' => 'in',
                'amount' => $cashIn->amount,
                'description' => $cashIn->description,
                'transaction_date' => $cashIn->date,
            ]);
        }
    }

    public function updated(CashIn $cashIn): void
    {
        if ($cashIn->account_id) {
            AccountTransaction::where('account_id', $cashIn->account_id)
                ->where('type', 'in')
                ->whereDate('transaction_date', $cashIn->date)
                ->where('amount', $cashIn->getOriginal('amount'))
                ->update([
                    'amount' => $cashIn->amount,
                    'description' => $cashIn->description,
                    'transaction_date' => $cashIn->date,
                ]);
        }
    }

    public function deleted(CashIn $cashIn): void
    {
        if ($cashIn->account_id) {
            AccountTransaction::where('account_id', $cashIn->account_id)
                ->where('type', 'in')
                ->whereDate('transaction_date', $cashIn->date)
                ->where('amount', $cashIn->amount)
                ->delete();
        }
    }
}
