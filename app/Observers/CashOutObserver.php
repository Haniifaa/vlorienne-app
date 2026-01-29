<?php

namespace App\Observers;

use App\Models\CashOut;
use App\Models\AccountTransaction;

class CashOutObserver
{
    public function created(CashOut $cashOut): void
    {
        if ($cashOut->account_id) {
            AccountTransaction::create([
                'account_id' => $cashOut->account_id,
                'type' => 'out',
                'amount' => $cashOut->amount,
                'description' => $cashOut->description . ' - ' . $cashOut->category,
                'transaction_date' => $cashOut->date,
            ]);
        }
    }

    public function updated(CashOut $cashOut): void
    {
        if ($cashOut->account_id) {
            AccountTransaction::where('account_id', $cashOut->account_id)
                ->where('type', 'out')
                ->whereDate('transaction_date', $cashOut->date)
                ->where('amount', $cashOut->getOriginal('amount'))
                ->update([
                    'amount' => $cashOut->amount,
                    'description' => $cashOut->description . ' - ' . $cashOut->category,
                    'transaction_date' => $cashOut->date,
                ]);
        }
    }

    public function deleted(CashOut $cashOut): void
    {
        if ($cashOut->account_id) {
            AccountTransaction::where('account_id', $cashOut->account_id)
                ->where('type', 'out')
                ->whereDate('transaction_date', $cashOut->date)
                ->where('amount', $cashOut->amount)
                ->delete();
        }
    }
}
