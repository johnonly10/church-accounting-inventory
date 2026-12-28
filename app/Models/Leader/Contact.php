<?php

namespace App\Models\Leader;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'message',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function replies()
    {
        return $this->hasMany(ContactReply::class);
    }

    public function latestReply()
    {
        return $this->hasOne(ContactReply::class)->latestOfMany();
    }

    /**
     * False on a database where the message tables have not been created yet.
     */
    public static function ready(): bool
    {
        return Schema::hasTable('contacts') && Schema::hasTable('contact_replies');
    }
}
