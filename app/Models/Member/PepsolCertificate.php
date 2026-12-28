<?php

namespace App\Models\Member;

use App\Models\Leader\Pepsol;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PepsolCertificate extends Model
{
    protected $fillable = [
        'user_id',
        'pepsol_id',
        'name',
        'description',
        'earned_at',
    ];

    protected $casts = [
        'earned_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function pepsol()
    {
        return $this->belongsTo(Pepsol::class);
    }

    public function earnedDate(): string
    {
        return $this->earned_at->timezone('Asia/Manila')->format('F j, Y');
    }
}
