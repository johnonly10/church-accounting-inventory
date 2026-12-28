<?php

namespace Database\Seeders;

use App\Models\Leader\Event;
use Illuminate\Database\Seeder;

/**
 * Sample details for the events of EventSeeder. Run it after that one.
 * Only empty details are filled in, so it never replaces what staff or leaders typed.
 */
class EventDetailSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->details() as $name => $details) {
            foreach (Event::where('name', $name)->get() as $event) {
                // Joining closes at the end of the day before the event.
                if ($details['capacity'] !== null) {
                    $details['join_until'] = $event->start_at->copy()->subDay()->setTime(23, 59);
                }

                $event->update(array_filter(
                    $details,
                    fn($value, $detail) => $value !== null && blank($event->{$detail}),
                    ARRAY_FILTER_USE_BOTH,
                ));
            }
        }
    }

    /**
     * No fee means the event is free, and no capacity means there is no limit.
     */
    private function details(): array
    {
        return [
            'Posterity - Corporate Prayer' => [
                'audience' => 'Children and their parents',
                'speaker' => 'Posterity Ministry',
                'program' => "2:00 PM Registration\n2:30 PM Praise and worship\n3:00 PM Bible story\n3:45 PM Games and activities\n4:30 PM Snacks and closing prayer",
                'reminders' => "Bring a Bible and a water bottle\nWear comfortable clothes\nChildren should come with a parent or guardian",
                'fee' => null,
                'capacity' => 80,
                'contact_person' => 'Posterity Ministry',
            ],
            'Sunday Worship' => [
                'audience' => 'Everyone is welcome',
                'speaker' => 'Church Pastor',
                'program' => "9:00 AM Opening prayer\n9:10 AM Praise and worship\n9:45 AM Message\n10:40 AM Offering and announcements\n10:50 AM Closing prayer",
                'reminders' => "Bring your Bible and a notebook\nPlease come 15 minutes early",
                'fee' => null,
                'capacity' => null,
                'contact_person' => 'Ushering Ministry',
            ],
            'Worship Thru Music' => [
                'audience' => 'Everyone who loves to worship through music',
                'speaker' => 'Music Ministry',
                'program' => "7:00 PM Opening prayer\n7:10 PM Worship songs\n8:00 PM Short message\n8:20 PM Special numbers\n8:50 PM Closing prayer",
                'reminders' => "Bring your Bible\nYou may bring your own instrument\nPlease come 15 minutes early",
                'fee' => null,
                'capacity' => 150,
                'contact_person' => 'Music Ministry',
            ],
            'Youth Fellowship' => [
                'audience' => 'Youth, ages 13 to 25',
                'speaker' => 'Youth Leaders',
                'program' => "4:00 PM Registration and games\n4:30 PM Praise and worship\n5:00 PM Bible teaching\n5:40 PM Small group sharing\n6:10 PM Food and fellowship",
                'reminders' => "Bring your Bible and a notebook\nWear comfortable clothes\nInvite a friend",
                'fee' => 50,
                'capacity' => 60,
                'contact_person' => 'Youth Leaders',
            ],
        ];
    }
}
