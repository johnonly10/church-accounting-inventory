<?php

namespace App\Models\Leader;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Image extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'type',
        'path',
        'is_active'
    ];

    public static function getTypeOptions()
    {
        return [
            'background_2' => 'Background 2',
            'background' => 'Background',
            'logo' => 'Logo',
        ];
    }
}
