<?php

namespace App\Models\Posterity;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * The permission of a guardian, with the words they agreed to.
 */
class PosterityConsent extends Model
{
    protected $fillable = [
        'user_id',
        'signed_name',
        'relationship',
        'statement',
        'signed_at',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
    ];

    public function registration()
    {
        return $this->belongsTo(PosterityRegistration::class, 'posterity_registration_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
