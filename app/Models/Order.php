<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_pengambilan' => 'date',
            'waktu_pengambilan' => 'datetime',
            'jam_gosend' => 'datetime',
            'total_harga' => 'float',
        ];
    }

    /**
     * Get the catalog for the order.
     */
    public function catalog()
    {
        return $this->belongsTo(Catalog::class);
    }

    /**
     * Get the cash in records for the order.
     */
    public function cashIns()
    {
        return $this->hasMany(CashIn::class);
    }

    /**
     * Get the account transactions for the order.
     */
    public function accountTransactions()
    {
        return $this->hasMany(AccountTransaction::class);
    }

    /**
     * Get the account for the order.
     */
    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
