<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

// Everyone has one private channel, and nobody can listen to the channel of someone else
Broadcast::channel('App.Models.User.{id}', fn(User $user, string $id) => (string) $user->id === $id);
