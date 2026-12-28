<?php

namespace App\Models\Music;

use App\Models\Concerns\IsAssignment;
use Illuminate\Database\Eloquent\Model;

/**
 * Who sings or plays at a music event.
 */
class MusicAssignment extends Model
{
    use IsAssignment;

    /**
     * The places in a team, as shown on the form of a new event.
     */
    public const SLOTS = [
        'drums' => 'Drums',
        'guitarist' => 'Guitarist',
        'lead_guitarist' => 'Lead guitarist',
        'bassist' => 'Bassist',
        'pianist' => 'Pianist',
        'singer_1' => 'Singer',
        'singer_2' => 'Singer',
        'singer_3' => 'Singer',
    ];

    /**
     * One person plays one of these at an event. Someone who plays can sing too.
     */
    public const INSTRUMENTS = ['Drums', 'Guitarist', 'Lead guitarist', 'Bassist', 'Pianist'];

    /**
     * @return array<int, string>
     */
    public static function parts(): array
    {
        return array_values(array_unique(self::SLOTS));
    }

    protected $fillable = [
        'user_id',
        'part',
    ];

    public function musicEvent()
    {
        return $this->belongsTo(MusicEvent::class);
    }
}
