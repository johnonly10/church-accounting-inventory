<?php

namespace App\Support;

use App\Models\Leader\Event;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolName;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/** Titles, descriptions and JSON-LD for the public pages. */
class SiteSeo
{
    /** @return array{title: string, description: string} */
    public static function page(?string $route, ?PepsolName $module = null, ?PepsolLesson $lesson = null, ?Event $event = null): array
    {
        $name = config('church.name');

        if ($event) {
            return [
                'title' => "{$event->name} | {$name}",
                'description' => Str::limit(Str::squish($event->short_description), 155),
            ];
        }

        if ($lesson) {
            return [
                'title' => "{$lesson->title} | {$module?->name} | {$name}",
                'description' => Str::limit(Str::squish($lesson->summary ?: "{$lesson->title}: a Pepsol discipleship lesson from {$name}."), 155),
            ];
        }

        if ($module) {
            return [
                'title' => "{$module->name} Lessons | {$name}",
                'description' => "Read the {$module->name} lessons in the Pepsol discipleship series from {$name}.",
            ];
        }

        return match ($route) {
            'about' => [
                'title' => "About Us | {$name}",
                'description' => "The story, mission, vision, values, beliefs and leaders of {$name}, founded in " . config('church.founded') . '.',
            ],
            'contact.index' => [
                'title' => "Contact Us | {$name}",
                'description' => "Get in touch with {$name} in Tanza, Cavite, or ask about joining a cellgroup.",
            ],
            'pepsol.index' => [
                'title' => "Pepsol Discipleship Modules | {$name}",
                'description' => 'Browse Pepsol modules: structured lessons designed to help you grow deeper in faith, one step at a time.',
            ],
            'events.index' => [
                'title' => "Events | {$name}",
                'description' => "See the upcoming and past events of {$name}, and join the next one.",
            ],
            'search' => [
                'title' => "Search | {$name}",
                'description' => "Search the lessons, events and pages of {$name}.",
            ],
            'terms' => [
                'title' => "Terms and Conditions | {$name}",
                'description' => "The terms that apply when you use the {$name} website.",
            ],
            'privacy' => [
                'title' => "Privacy Policy | {$name}",
                'description' => "What personal information the {$name} website collects and how it is used.",
            ],
            'cookies' => [
                'title' => "Cookie Policy | {$name}",
                'description' => "The cookies that the {$name} website needs to work.",
            ],
            'copyright' => [
                'title' => "Copyright Notice | {$name}",
                'description' => "Who owns the content of the {$name} website and how you may use it.",
            ],
            'guidelines' => [
                'title' => "Community Guidelines | {$name}",
                'description' => "How we treat each other on the {$name} website.",
            ],
            'privacy-requests.create' => [
                'title' => "Data Privacy Requests | {$name}",
                'description' => "Ask {$name} to show, correct or delete your personal information.",
            ],
            default => ['title' => $name, 'description' => config('church.description')],
        };
    }

    /** @return list<array{day: string, time: string}> */
    public static function services(): array
    {
        return array_map(fn ($service) => [
            'day' => $service['day'],
            'time' => Carbon::parse($service['time'])->format('g:i A'),
        ], config('church.services'));
    }

    public static function address(): string
    {
        $address = config('church.address');

        return "{$address['street']}, {$address['city']}, {$address['region']}, Philippines";
    }

    public static function jsonLd(array $page, string $url, iterable $modules = [], ?PepsolName $module = null, ?PepsolLesson $lesson = null): array
    {
        $home = route('home');
        $organization = ['@id' => "{$home}#organization"];
        $church = ['@id' => "{$home}#church"];
        $address = [
            '@type' => 'PostalAddress',
            'streetAddress' => config('church.address.street'),
            'addressLocality' => config('church.address.city'),
            'addressRegion' => config('church.address.region'),
            'addressCountry' => config('church.address.country'),
        ];
        $contact = array_filter([
            'telephone' => config('church.phone'),
            'email' => config('church.email'),
        ]);
        $identity = [
            'name' => config('church.name'),
            'description' => config('church.description'),
            'url' => $home,
            'address' => $address,
            'sameAs' => config('church.profiles'),
        ] + $contact;

        $graph = [
            ['@type' => 'Organization'] + $organization + $identity + [
                'logo' => asset('Images/logo.png'),
                'image' => asset('Images/Home/hero-church.webp'),
                'foundingDate' => config('church.founded'),
                'location' => $church,
                'contactPoint' => [
                    '@type' => 'ContactPoint',
                    'contactType' => 'General inquiries',
                    'url' => route('contact.index'),
                ] + $contact,
            ],
            ['@type' => 'Church'] + $church + $identity + [
                'image' => asset('Images/Home/hero-church.webp'),
                'event' => array_map(fn ($service) => [
                    '@type' => 'Event',
                    'name' => "{$service['day']} service",
                    'location' => $church,
                    'organizer' => $organization,
                    'eventSchedule' => [
                        '@type' => 'Schedule',
                        'repeatFrequency' => 'P1W',
                        'byDay' => "https://schema.org/{$service['day']}",
                        'startTime' => "{$service['time']}:00",
                        'scheduleTimezone' => 'Asia/Manila',
                    ],
                ], config('church.services')),
            ],
            [
                '@type' => 'WebSite',
                '@id' => "{$home}#website",
                'name' => config('church.name'),
                'url' => $home,
                'publisher' => $organization,
            ],
            [
                '@type' => 'WebPage',
                '@id' => "{$url}#webpage",
                'name' => $page['title'],
                'description' => $page['description'],
                'url' => $url,
                'isPartOf' => ['@id' => "{$home}#website"],
                'about' => $organization,
            ],
        ];

        foreach ($module ? [$module] : $modules as $item) {
            $courseUrl = route('pepsol.lessons', $item);
            $graph[] = [
                '@type' => 'Course',
                '@id' => "{$courseUrl}#course",
                'name' => $item->name,
                'description' => "Pepsol discipleship module: {$item->name}.",
                'url' => $courseUrl,
                'provider' => $organization,
            ];
        }

        if ($module && $lesson) {
            $graph[] = [
                '@type' => 'LearningResource',
                '@id' => "{$url}#lesson",
                'name' => $lesson->title,
                'description' => $page['description'],
                'url' => $url,
                'learningResourceType' => 'Lesson',
                'isPartOf' => ['@id' => route('pepsol.lessons', $module) . '#course'],
            ];
        }

        return ['@context' => 'https://schema.org', '@graph' => $graph];
    }

    /** JSON that is safe to print inside a <script> element. */
    public static function encode(array $data): string
    {
        return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }
}
