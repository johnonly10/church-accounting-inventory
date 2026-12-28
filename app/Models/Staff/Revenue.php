<?php

namespace App\Models\Staff;

use App\Models\Concerns\RecordsUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Revenue extends Model
{
    use HasFactory, RecordsUser, SoftDeletes;

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    protected $fillable = [
        'amount',
        'payment_method',
        'revenue_type_id',
        'name',
        'revenue_collection_id',
        'beneficiary',
    ];

    public function revenueCollection()
    {
        return $this->belongsTo(RevenueCollection::class)->withTrashed();
    }

    public function revenueType()
    {
        return $this->belongsTo(RevenueType::class)->withTrashed();
    }



    public static function getPaymentOptions()
    {
        return [
            'online' => 'Online',
            'cash' => 'Cash',
        ];
    }

    public static function getBeneficiaryOptions()
    {
        return [
            'general' => 'General',
            'pastor' => 'Pastor',
        ];
    }
}
