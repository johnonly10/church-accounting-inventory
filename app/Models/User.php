<?php

namespace App\Models;

use App\Http\Services\Notifications\SiteNotifier;
use App\Http\Services\Shared\NotificationSender;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use App\Support\Notice;
use App\Models\Leader\Contact;
use App\Models\Leader\ContactReply;
use App\Models\Leader\Event;
use App\Models\Staff\Department;
use App\Models\Staff\Leader;
use App\Models\Staff\Ministry;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolType;
use App\Models\Staff\Position;
use App\Models\Leader\PepsolCategory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    // Roles that work in the back office. Members use the public site
    public const OFFICE_ROLES = ['STAFF', 'LEADER', 'PASTOR', 'USHERING', 'MUSIC', 'DANCE', 'MEDIA', 'MAINTENANCE', 'POSTERITY', 'IT'];

    protected $fillable = [
        'department_id',
        'leader_id',
        'role_id',
        'ministry_id',
        'position_id',
        'pepsol_type_id',
        'name',
        'path',
        'email',
        'password',
        'roletype'
    ];

    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function booted(): void
    {
        // A new address has to be checked again
        static::updating(function (self $user) {
            if ($user->isDirty('email') && !$user->isDirty('email_verified_at')) {
                $user->email_verified_at = null;
            }
        });
    }

    public function sendEmailVerificationNotification(): void
    {
        app(NotificationSender::class)->send([$this], new VerifyEmailNotification);
    }

    public function sendPasswordResetNotification(#[\SensitiveParameter] $token): void
    {
        $this->notify(new ResetPasswordNotification($token));
        app(SiteNotifier::class)->tellNow([$this], new Notice('security', 'A new password was asked for', 'We sent a link to your email. If this was not you, your password stays the same and there is nothing to do.', key: 'password.asked'));
    }

    public function worksInOffice(): bool
    {
        return in_array($this->roletype, self::OFFICE_ROLES, true);
    }

    // Whether this account may only work after two-step sign-in is turned on
    public function mustUseTwoFactor(): bool
    {
        return in_array($this->roletype, config('security.two_factor.required_roles'), true);
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    // Route name of the first page of this user's role
    public function homeRoute(): string
    {
        return match ($this->roletype) {
            'STAFF' => 'staff.index',
            'LEADER' => 'leader.dashboard.index',
            'PASTOR' => 'pastor.index',
            'USHERING', 'MUSIC', 'DANCE', 'MEDIA', 'MAINTENANCE', 'POSTERITY', 'IT' => strtolower($this->roletype) . '.dashboard',
            'MEMBER' => 'member.profiles.index',
            default => 'home',
        };
    }

    public static function getRoleOptions(): array
    {
        return [
            'PASTOR' => 'Pastor',
            'STAFF' => 'Staff',
            'LEADER' => 'Leader',
            'USHERING' => 'Ushering',
            'MUSIC' => 'Music',
            'DANCE' => 'Dance',
            'MEDIA' => 'Media',
            'MAINTENANCE' => 'Maintenance',
            'POSTERITY' => 'Posterity',
            'IT' => 'IT',
            'MEMBER' => 'Member',
        ];
    }

    public function roleLabel(): string
    {
        return self::getRoleOptions()[$this->roletype] ?? $this->roletype;
    }

    // Photo address, or null when there is none
    public function photoUrl(): ?string
    {
        foreach ($this->path ? [$this->path, 'Profile/' . $this->path] : [] as $path) {
            if (is_file(public_path('storage/' . $path))) {
                return asset('storage/' . $path);
            }
        }

        return null;
    }


    // People whose role has this permission, see config/permissions.php
    public function scopeWithPermission($query, string $permission)
    {
        return $query->whereIn('roletype', config('permissions')[$permission]);
    }

    // People who serve as ushers
    public function scopeUshers($query)
    {
        return $query->servingIn('USHERING');
    }

    // The admins of a ministry and its members
    public function scopeServingIn($query, string $role)
    {
        return $query->where(fn($q) => $q
            ->where('roletype', $role)
            ->orWhere('ministry_id', Ministry::forRole($role)->id));
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function leader()
    {
        return $this->belongsTo(Leader::class);
    }

    public function ministry()
    {
        return $this->belongsTo(Ministry::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    public function pepsolCategory()
    {
        return $this->hasMany(PepsolCategory::class);
    }

    public function pepsolType()
    {
        return $this->belongsTo(PepsolType::class, 'pepsol_type_id');
    }

    public function completedLessons()
    {
        return $this->belongsToMany(PepsolLesson::class, 'pepsol_user_lesson_progress')
            ->withPivot('completed', 'completed_at')
            ->withTimestamps();
    }

    public function hasCompletedLesson($lessonId)
    {
        return $this->completedLessons()
            ->where('pepsol_lesson_id', $lessonId)
            ->wherePivot('completed', true)
            ->exists();
    }

    // Archived events stay in the member's history
    public function joinedEvents()
    {
        return $this->belongsToMany(Event::class, 'event_registrations')->withTrashed()->withTimestamps();
    }

    public function contactReplies()
    {
        return $this->hasMany(ContactReply::class, 'user_id');
    }
}
