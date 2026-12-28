<?php

namespace App\Http\Services\Guest;

use App\Models\Leader\Event;
use App\Models\Leader\PepsolLesson;
use App\Models\Leader\PepsolName;
use App\Support\SiteSeo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Search of the public site: lessons, modules, events and pages.
 *
 * It looks for every word first. When that finds nothing it corrects typing mistakes, then accepts
 * results with only some of the words. The status tells the page which of these happened.
 */
class SearchService
{
    private Collection $items;

    private ?Collection $known = null;

    /**
     * @return array{query: string, status: string, results: Collection, total: int, corrected: ?string, related: array, popular: array}
     */
    public function search(string $query, int $limit): array
    {
        $this->items = $this->items();
        $this->known = null;
        $words = $this->queryWords($query);
        $corrected = null;
        $results = collect();
        $status = 'empty';

        if ($words) {
            $status = 'found';
            $results = $this->find($words);

            if ($results->isEmpty()) {
                $fixed = array_map(fn($word) => $this->correct($word), $words);

                if ($fixed !== $words) {
                    $words = $fixed;
                    $corrected = implode(' ', $fixed);
                    $status = 'corrected';
                    $results = $this->find($words);
                }
            }

            if ($results->isEmpty() && count($words) > 1) {
                $status = 'partial';
                $results = $this->find($words, false);
            }

            if ($results->isEmpty()) {
                $status = 'none';
                $corrected = null;
            }
        } elseif ($query !== '') {
            $status = 'none';
        }

        return [
            'query' => $query,
            'status' => $status,
            'results' => $results->take($limit)->map(fn($item) => $this->withExcerpt($item, $words)),
            'total' => $results->count(),
            'corrected' => $corrected,
            'related' => match (true) {
                $results->isEmpty() => [],
                $status === 'partial' => $this->usefulWords($words),
                default => $this->related($words, $results),
            },
            'popular' => in_array($status, ['empty', 'none'], true) ? $this->popular() : [],
        ];
    }

    /**
     * Everything that can be found. "strong" and "extra" are lists of words, "body" is one long text.
     */
    private function items(): Collection
    {
        $lessons = PepsolLesson::published()->has('name')->with(['name', 'topic'])->orderBy('id')->get();

        $texts = DB::table('pepsol_lesson_blocks')
            ->join('pepsol_lesson_parts', 'pepsol_lesson_parts.id', '=', 'pepsol_lesson_blocks.pepsol_lesson_part_id')
            ->whereIn('pepsol_lesson_id', $lessons->modelKeys())
            ->orderBy('pepsol_lesson_blocks.id')
            ->get(['pepsol_lesson_id', 'content', 'reference'])
            ->groupBy('pepsol_lesson_id')
            ->map(fn($blocks) => $blocks->map(fn($block) => "{$block->content} {$block->reference}")->implode(' '));

        $lessonItems = $lessons->map(fn($lesson) => $this->item(
            'Lesson',
            $lesson->title,
            $lesson->subtitle,
            route('pepsol.details', [$lesson->name, $lesson]),
            "{$lesson->topic?->name} {$lesson->name->name} lesson",
            "{$lesson->summary} " . ($texts[$lesson->id] ?? ''),
            implode(' · ', array_filter([$lesson->name->name, $lesson->topic?->name])),
        ));

        $moduleItems = PepsolName::withCount(['lessons' => fn($query) => $query->published()])
            ->whereHas('lessons', fn($query) => $query->published())
            ->get()
            ->map(fn($module) => $this->item(
                'Module',
                $module->name,
                $module->lessons_count . ' ' . Str::plural('lesson', $module->lessons_count),
                route('pepsol.lessons', $module),
                'pepsol module',
            ));

        $eventItems = Event::orderBy('start_at')->get()->map(fn($event) => $this->item(
            'Event',
            $event->name,
            implode(' · ', array_filter([$event->start_at?->format('M j, Y, g:i A'), $event->location])),
            route('events.show', $event->slug),
            "event events {$event->short_description}",
            (string) $event->description,
        ));

        $pageItems = collect(config('search.pages'))->map(fn($page) => $this->item(
            'Page',
            $page['title'],
            empty($page['services']) ? $page['text'] : collect(SiteSeo::services())
                ->map(fn($service) => "{$service['day']} {$service['time']}")->implode(' · '),
            route($page['route']),
            $page['keywords'],
        ));

        return collect()->concat($pageItems)->concat($moduleItems)->concat($eventItems)->concat($lessonItems);
    }

    private function item(string $type, string $title, ?string $subtitle, string $url, string $extra, string $body = '', string $place = ''): array
    {
        $body = Str::squish(str_replace('*', '', $body));

        return [
            'type' => $type,
            'title' => $title,
            'subtitle' => $subtitle,
            'place' => $place,
            'url' => $url,
            'text' => $body,
            'excerpt' => null,
            // The second line of a page only describes it, so it counts less than the title of a lesson.
            'strong' => $this->words($type === 'Page' ? $title : "{$title} {$subtitle}"),
            'extra' => $this->words($type === 'Page' ? "{$extra} {$subtitle}" : $extra),
            'body' => ' ' . implode(' ', $this->words($body)) . ' ',
            'labels' => "{$title} {$subtitle} {$extra}",
        ];
    }

    /**
     * Lower case words without accents. "Pag-ibig" becomes "pagibig".
     */
    private function words(string $text): array
    {
        $text = str_replace(['-', "'", '’', '‘'], '', Str::lower(Str::ascii($text)));

        return array_values(array_filter(preg_split('/[^a-z0-9]+/', $text), fn($word) => $word !== ''));
    }

    private function queryWords(string $query): array
    {
        $words = array_values(array_unique($this->words($query)));
        $useful = array_values(array_diff($words, config('search.ignored')));

        return array_slice($useful ?: $words, 0, 8);
    }

    /**
     * Items with every word, or with at least one, best first.
     */
    private function find(array $words, bool $every = true): Collection
    {
        $searches = array_map(fn($word) => [$word, $this->sameMeaning($word)], $words);
        $phrase = implode(' ', $words);
        $phrases = count($words) > 1 ? $this->phrases($words) : [];

        $found = $this->items->map(function ($item) use ($searches, $phrase, $phrases) {
            $score = 0;
            $matched = 0;
            $inHeading = false;

            foreach ($searches as [$word, $others]) {
                $points = max(10 * $this->match($word, $item['strong']), 6 * $this->match($word, $item['extra']));

                foreach ($others as $other) {
                    $points = max($points, 8 * $this->match($other, $item['strong']), 5 * $this->match($other, $item['extra']));
                }

                $inHeading = $inHeading || $points > 0;

                if ($points == 0 && $this->inText($word, $item['body'])) {
                    $points = 1;
                } elseif ($points == 0 && collect($others)->contains(fn($other) => $this->inText($other, $item['body']))) {
                    $points = 0.5;
                }

                $score += $points;
                $matched += $points > 0 ? 1 : 0;
            }

            // The words together in the text, such as a Bible verse
            if (Str::contains($item['body'], $phrases)) {
                $score += 12;
                $matched = count($searches);
            }

            if ($matched && implode(' ', $this->words($item['title'])) === $phrase) {
                $score += 20;
            }

            return $item + ['score' => $score, 'matched' => $matched, 'inHeading' => $inHeading];
        })->filter(fn($item) => $every ? $item['matched'] === count($searches) : $item['matched'] > 0);

        // Lessons that only mention a word in their text help when there is little else.
        $headings = $found->where('inHeading', true);

        return ($headings->count() >= 5 ? $headings : $found)
            ->sortBy([['matched', 'desc'], ['score', 'desc']])
            ->values();
    }

    /**
     * How well a word fits a list of words: 1 is the same word, 0 is nothing.
     */
    private function match(string $search, array $words): float
    {
        $best = 0;

        foreach ($words as $word) {
            if ($word === $search) {
                return 1;
            }

            if (ctype_digit($search)) {
                continue; // "Lesson 1" is not "Lesson 10"
            }

            if (str_starts_with($word, $search)) {
                $best = max($best, 0.8);
            } elseif (strlen($word) > 3 && strlen($search) - strlen($word) <= 3 && str_starts_with($search, $word)) {
                $best = max($best, 0.7); // "events" and "event"
            } elseif (strlen($search) > 3 && str_contains($word, $search)) {
                $best = max($best, 0.5);
            }
        }

        return $best;
    }

    private function inText(string $word, string $body): bool
    {
        return strlen($word) > 2 && str_contains($body, " {$word}");
    }

    /**
     * The words side by side, also with one of them in the other language: "john 3 16" and "juan 3 16".
     */
    private function phrases(array $words): array
    {
        $phrases = [$words];

        foreach ($words as $place => $word) {
            foreach ($this->sameMeaning($word) as $other) {
                $phrases[] = array_replace($words, [$place => $other]);
            }
        }

        return array_map(fn($phrase) => ' ' . implode(' ', $phrase) . ' ', $phrases);
    }

    private function sameMeaning(string $word): array
    {
        return collect(config('search.same'))
            ->map(fn($group) => $this->words(implode(' ', $group)))
            ->filter(fn($group) => in_array($word, $group, true))
            ->flatten()
            ->reject(fn($other) => $other === $word)
            ->all();
    }

    /**
     * The closest known word when this one is not used anywhere on the site.
     */
    private function correct(string $word): string
    {
        if (strlen($word) < 4 || ctype_digit($word) || $this->find([$word])->isNotEmpty()) {
            return $word;
        }

        $best = $word;
        $bestDistance = strlen($word) < 6 ? 2 : 3;

        foreach ($this->knownWords()->keys() as $known) {
            $distance = levenshtein($word, $known);

            // Two mistakes are only accepted when the first letter is right: "monday" is not "sunday".
            if ($distance < $bestDistance && ($distance < 2 || $known[0] === $word[0])) {
                $best = $known;
                $bestDistance = $distance;
            }
        }

        return $best;
    }

    /**
     * The words of titles and keywords, each with how it is written: "pagibig" => "pag-ibig".
     */
    private function knownWords(): Collection
    {
        return $this->known ??= $this->items->pluck('labels')
            ->concat(collect(config('search.same'))->flatten())
            ->flatMap(fn($text) => preg_split('/[^\pL\pN\'’-]+/u', Str::lower($text)))
            ->mapWithKeys(fn($word) => [implode('', $this->words($word)) => $word])
            ->filter(fn($word, $key) => strlen($key) > 3);
    }

    /**
     * Other searches near this one: the rest of a half-typed word, or the same meaning in the other language.
     * Searches that would show the same results twice are left out.
     */
    private function related(array $words, Collection $results): array
    {
        $last = end($words);
        $before = array_slice($words, 0, -1);
        $known = $this->knownWords();

        $others = $known->has($last)
            ? ($before ? [] : $this->sameMeaning($last))
            : $known->keys()->filter(fn($word) => strlen($last) > 1 && str_starts_with($word, $last));

        $seen = $known->has($last) ? [$results->pluck('url', 'title')->sort()->toJson() => true] : [];
        $related = [];

        foreach ($others as $other) {
            $found = $this->find([...$before, $other]);
            $key = $found->pluck('url', 'title')->sort()->toJson();

            if ($found->isEmpty() || isset($seen[$key])) {
                continue;
            }

            $seen[$key] = true;
            $related[] = Str::ucfirst(implode(' ', [...$before, $known[$other] ?? $other]));

            if (count($related) === 4) {
                break;
            }
        }

        return $related;
    }

    /**
     * The words that find something on their own, for a search that only partly matched.
     */
    private function usefulWords(array $words): array
    {
        return collect($words)
            ->filter(fn($word) => strlen($word) > 2 && $this->find([$word])->contains('inHeading', true))
            ->map(fn($word) => Str::ucfirst($this->knownWords()[$word] ?? $word))
            ->take(4)
            ->values()
            ->all();
    }

    private function popular(): array
    {
        return array_values(array_filter(
            config('search.popular'),
            fn($search) => $this->find($this->queryWords($search))->isNotEmpty(),
        ));
    }

    /**
     * Shows where the word is when it is only in the text of a lesson.
     */
    private function withExcerpt(array $item, array $words): array
    {
        if (!$item['inHeading']) {
            $search = implode(' ', $words);
            $others = collect($words)->flatMap(fn($word) => [$word, ...$this->sameMeaning($word)])
                ->map(fn($word) => $this->knownWords()[$word] ?? $word);

            foreach ([$search, ...$others] as $word) {
                if ($excerpt = Str::excerpt($item['text'], $word, ['radius' => 60])) {
                    $item['excerpt'] = $excerpt;
                    break;
                }
            }
        }

        return $item;
    }
}
