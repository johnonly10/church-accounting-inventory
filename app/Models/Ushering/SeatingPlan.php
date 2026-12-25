<?php

namespace App\Models\Ushering;

use App\Models\Concerns\RecordsUser;
use App\Models\Leader\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeatingPlan extends Model
{
    use RecordsUser, SoftDeletes;

    /**
     * The most chairs one plan can have. The drawing gets slow and unreadable after this.
     */
    public const MAX_SEATS = 3000;

    protected $fillable = [
        'event_id',
        'name',
        'setup',
        'notes',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    public static function getSetupOptions(): array
    {
        return [
            'regular' => 'Regular',
            'side' => 'Podium at the side',
        ];
    }

    /**
     * The groups of chairs in each setup, in the order their rows get letters.
     */
    public static function getSections(string $setup): array
    {
        return match ($setup) {
            'regular' => ['main' => 'Chairs facing the front'],
            'side' => [
                'top' => 'Chairs above the podium',
                'right' => 'Chairs facing the podium',
                'bottom' => 'Chairs below the podium',
            ],
            default => [],
        };
    }

    public function rows()
    {
        return $this->hasMany(SeatingPlanRow::class)->orderBy('id');
    }

    public function facilitators()
    {
        return $this->hasMany(SeatingPlanFacilitator::class)->orderBy('id');
    }

    /**
     * The plan still shows its event after the event is archived.
     */
    public function event()
    {
        return $this->belongsTo(Event::class)->withTrashed();
    }

    public function seats()
    {
        return $this->hasMany(SeatingPlanSeat::class);
    }

    /**
     * Plans that are not over yet. A plan stays until the end of its day.
     */
    public function scopeUpcoming($query)
    {
        return $query->whereRaw('COALESCE(ends_at, starts_at) >= ?', [today()]);
    }

    /**
     * Who can see the chairs and mark them. Admins always can.
     * A member only when the admin made them a facilitator of this plan, until the day is over.
     */
    public function isOpenTo(User $user): bool
    {
        if ($user->roletype === 'USHERING') {
            return true;
        }

        return ($this->ends_at ?? $this->starts_at)?->gte(today())
            && $this->facilitators()->where('user_id', $user->id)->exists();
    }

    /**
     * How many chairs each row has. Rows are counted like on the drawing: 0 is row A.
     */
    public function rowSizes(): array
    {
        $sizes = [];

        foreach ($this->layout() as $lines) {
            foreach ($lines as $line) {
                $seats = $line['left_seats'] + $line['middle_seats'] + $line['right_seats'];
                array_push($sizes, ...array_fill(0, $line['row_count'], $seats));
            }
        }

        return $sizes;
    }

    /**
     * The date and time in words. The end shows its date only when it is on another day.
     */
    public function schedule(): string
    {
        if (!$this->starts_at) {
            return 'No date yet';
        }

        $start = $this->starts_at->format('l, F j, Y, g:i A');

        return $this->ends_at
            ? $start . ' to ' . $this->ends_at->format($this->ends_at->isSameDay($this->starts_at) ? 'g:i A' : 'F j, Y, g:i A')
            : $start;
    }

    public function setupLabel(): string
    {
        return self::getSetupOptions()[$this->setup];
    }

    public function seatCount(): int
    {
        return $this->rows->sum(fn(SeatingPlanRow $row) => $row->seatCount());
    }

    /**
     * The lines of every section of this setup, for the form and the drawing.
     */
    public function layout(): array
    {
        return collect(self::getSections($this->setup))
            ->map(fn($label, $section) => $this->rows->where('section', $section)
                ->map(fn(SeatingPlanRow $row) => $row->only(SeatingPlanRow::NUMBERS))
                ->values()
                ->all())
            ->all();
    }
}
