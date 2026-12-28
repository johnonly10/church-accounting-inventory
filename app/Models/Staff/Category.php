<?php

namespace App\Models\Staff;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes, HasFactory;

    protected $fillable = [
        'name',
        'code',
        'type',
    ];

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public static function getTypeOptions()
    {
        return [
            'asset' => 'Asset',
            'liability' => 'Liability',
            'equity' => 'Equity',
            'funds' => 'Funds',
            'expenses' => 'Expenses',
            'receipts' => 'Receipts',
        ];
    }
}
