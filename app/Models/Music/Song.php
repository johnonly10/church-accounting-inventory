<?php

namespace App\Models\Music;

use App\Models\Dance\DanceChoreography;
use Illuminate\Database\Eloquent\Model;

/**
 * A song. Music uses it in lineups and dance adds choreographies to it.
 */
class Song extends Model
{
    protected $fillable = [
        'title',
        'artist',
        'link',
    ];

    public function lineups()
    {
        return $this->hasMany(MusicLineup::class);
    }

    public function choreographies()
    {
        return $this->hasMany(DanceChoreography::class);
    }
}
