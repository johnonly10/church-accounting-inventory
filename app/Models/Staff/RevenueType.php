<?php

namespace App\Models\Staff;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RevenueType extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
    ];

    public function revenues()
    {
        return $this->hasMany(Revenue::class);
    }

    public function revenueCashCounts()
    {
        return $this->hasMany(RevenueCashCount::class);
    }
}
