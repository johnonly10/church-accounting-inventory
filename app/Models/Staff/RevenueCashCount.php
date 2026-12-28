<?php

namespace App\Models\Staff;

use App\Models\Concerns\RecordsUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RevenueCashCount extends Model
{
    use HasFactory, RecordsUser, SoftDeletes;

    /**
     * Every bill and coin that can be counted, from largest to smallest.
     */
    public const DENOMINATIONS = [
        'bill_1000' => ['label' => '₱1,000', 'value' => 1000, 'group' => 'Bills'],
        'bill_500' => ['label' => '₱500', 'value' => 500, 'group' => 'Bills'],
        'bill_200' => ['label' => '₱200', 'value' => 200, 'group' => 'Bills'],
        'bill_100' => ['label' => '₱100', 'value' => 100, 'group' => 'Bills'],
        'bill_50' => ['label' => '₱50', 'value' => 50, 'group' => 'Bills'],
        'bill_20' => ['label' => '₱20', 'value' => 20, 'group' => 'Bills'],
        'coin_20' => ['label' => '₱20 coin', 'value' => 20, 'group' => 'Coins'],
        'coin_10' => ['label' => '₱10 coin', 'value' => 10, 'group' => 'Coins'],
        'coin_5' => ['label' => '₱5 coin', 'value' => 5, 'group' => 'Coins'],
        'coin_1' => ['label' => '₱1 coin', 'value' => 1, 'group' => 'Coins'],
        'centimo_25' => ['label' => '25¢', 'value' => 0.25, 'group' => 'Centavos'],
        'centimo_10' => ['label' => '10¢', 'value' => 0.10, 'group' => 'Centavos'],
        'centimo_5' => ['label' => '5¢', 'value' => 0.05, 'group' => 'Centavos'],
        'centimo_1' => ['label' => '1¢', 'value' => 0.01, 'group' => 'Centavos'],
    ];

    protected $fillable = [
        'date',
        'bill_1000',
        'bill_500',
        'bill_200',
        'bill_100',
        'bill_50',
        'bill_20',
        'coin_20',
        'coin_10',
        'coin_5',
        'coin_1',
        'centimo_25',
        'centimo_10',
        'centimo_5',
        'centimo_1',
        'revenue_type_id',
    ];

    protected $casts = [
        'date' => 'datetime',
        'revenue_id' => 'integer',

        'bill_1000' => 'integer',
        'bill_500'  => 'integer',
        'bill_200'  => 'integer',
        'bill_100'  => 'integer',
        'bill_50'   => 'integer',
        'bill_20'   => 'integer',

        'coin_20' => 'integer',
        'coin_10' => 'integer',
        'coin_5'  => 'integer',
        'coin_1'  => 'integer',

        'centimo_25' => 'integer',
        'centimo_10' => 'integer',
        'centimo_5'  => 'integer',
        'centimo_1'  => 'integer',
    ];

    public function revenueType()
    {
        return $this->belongsTo(RevenueType::class)->withTrashed();
    }

    /**
     * Total peso value of every bill and coin in this count.
     */
    public function getTotalAttribute(): float
    {
        $total = 0;

        foreach (self::DENOMINATIONS as $field => $denomination) {
            $total += (int) $this->$field * $denomination['value'];
        }

        return round($total, 2);
    }
}
