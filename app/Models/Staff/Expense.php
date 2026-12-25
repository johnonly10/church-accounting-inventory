<?php

namespace App\Models\Staff;

use App\Models\Concerns\RecordsUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, RecordsUser, SoftDeletes;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'amount',
        'date',
        'paid',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];


    public function category()
    {
        return $this->belongsTo(Category::class)->withTrashed();
    }

    public static function getPaidOptions()
    {
        return [
            'online' => 'Online',
            'cash' => 'Cash',
        ];
    }
}
