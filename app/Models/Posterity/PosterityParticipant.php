<?php

namespace App\Models\Posterity;

use App\Casts\EncryptedText;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * A child. The guardian is the member who registered the child and gets the emails.
 */
class PosterityParticipant extends Model
{
    protected $fillable = [
        'guardian_id',
        'name',
        'birthdate',
        'medical_notes',
        'emergency_contact',
        'emergency_number',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'medical_notes' => EncryptedText::class,
        'emergency_contact' => EncryptedText::class,
        'emergency_number' => EncryptedText::class,
    ];

    public function guardian()
    {
        return $this->belongsTo(User::class, 'guardian_id');
    }

    public function registrations()
    {
        return $this->hasMany(PosterityRegistration::class);
    }

    public function age(): int
    {
        return $this->birthdate->age;
    }
}
