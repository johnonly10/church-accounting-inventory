<?php

namespace App\Models\Staff;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

class Ministry extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'roletype',
    ];

    // Roles of the ministries that members join with an application
    public const APPLICATION_ROLES = ['USHERING', 'MUSIC', 'DANCE', 'MEDIA', 'MAINTENANCE', 'POSTERITY', 'STAFF'];

    // Ministries that are not named after the role that manages them
    private const NAMES = ['STAFF' => 'Finance Ministry'];

    // The ministries that members join with an application
    public static function withApplications(): Collection
    {
        $found = self::withTrashed()->whereIn('roletype', self::APPLICATION_ROLES)->get()->keyBy('roletype');

        return collect(self::APPLICATION_ROLES)->map(fn($role) => $found->get($role) ?? self::forRole($role));
    }

    // The ministry that a role manages. It is made when it is missing
    public static function forRole(string $role): self
    {
        $ministry = self::withTrashed()->firstWhere('roletype', $role);

        if (!$ministry) {
            $ministry = self::withTrashed()->firstOrNew(['name' => self::NAMES[$role] ?? ucfirst(strtolower($role)) . ' Ministry']);
            $ministry->fill(['roletype' => $role])->save();
        }

        return $ministry;
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
