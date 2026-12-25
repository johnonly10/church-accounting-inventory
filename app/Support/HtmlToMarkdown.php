<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

/** Turns the <main> element of one of our own pages into Markdown. */
class HtmlToMarkdown
{
    private const SKIP = ['script', 'style', 'svg', 'noscript', 'template', 'form', 'button', 'select', 'input', 'textarea', 'iframe', 'i', 'img', 'aside'];

    private const BLOCKS = ['p', 'div', 'section', 'article', 'header', 'footer', 'nav', 'main', 'figure', 'details', 'summary', 'table', 'tr', 'dl', 'dt', 'dd'];

    // The homepage prints its content twice; the mobile copy is a repeat.
    private const SKIP_CLASSES = ['home-mobile-layout'];

    // Event cards and FAQ questions are buttons, but they carry real content.
    private const KEEP_CLASSES = ['tour-card', 'faq-card__header'];

    public function __construct(private string $origin) {}

    public function convert(string $html): string
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $main = $document->getElementsByTagName('main')->item(0);

        return $main ? $this->tidy($this->children($main)) : '';
    }

    private function children(DOMNode $node): string
    {
        $markdown = '';
        foreach ($node->childNodes as $child) {
            $markdown .= $this->node($child);
        }

        return $markdown;
    }

    private function node(DOMNode $node): string
    {
        if ($node instanceof DOMText) {
            return preg_replace('/\s+/u', ' ', $node->data);
        }

        if (! $node instanceof DOMElement || $this->isSkipped($node)) {
            return '';
        }

        $tag = strtolower($node->tagName);

        if ($tag === 'br') {
            return "\n";
        }
        if ($tag === 'hr') {
            return "\n\n---\n\n";
        }

        $content = $this->children($node);
        $inline = trim(preg_replace('/\s+/u', ' ', $content));

        if ($inline === '') {
            return ' ';
        }

        return match (true) {
            (bool) preg_match('/^h([1-6])$/', $tag, $match) => "\n\n" . str_repeat('#', (int) $match[1]) . " {$inline}\n\n",
            str_contains($node->getAttribute('class'), 'faq-card__header') => "\n\n### {$inline}\n\n",
            $tag === 'a' => $this->link($node, $inline),
            in_array($tag, ['strong', 'b'], true) => " **{$inline}** ",
            $tag === 'em' => " *{$inline}* ",
            $tag === 'li' => "\n- {$inline}\n",
            in_array($tag, ['ul', 'ol'], true) => "\n\n{$content}\n\n",
            $tag === 'blockquote' => "\n\n> " . preg_replace('/\n+/', "\n> ", $this->tidy($content)) . "\n\n",
            in_array($tag, self::BLOCKS, true), $tag === 'button' => "\n\n{$content}\n\n",
            default => $content,
        };
    }

    private function isSkipped(DOMElement $node): bool
    {
        $classes = preg_split('/\s+/', $node->getAttribute('class'));

        if (array_intersect($classes, self::KEEP_CLASSES)) {
            return false;
        }

        return in_array(strtolower($node->tagName), self::SKIP, true)
            || $node->getAttribute('aria-hidden') === 'true'
            || $node->hasAttribute('hidden')
            || (bool) array_intersect($classes, self::SKIP_CLASSES);
    }

    private function link(DOMElement $node, string $text): string
    {
        $href = trim($node->getAttribute('href'));

        if ($href === '' || str_starts_with($href, '#') || str_starts_with(strtolower($href), 'javascript:')) {
            return $text;
        }
        if (! preg_match('/^[a-z][a-z0-9+.-]*:/i', $href)) {
            $href = $this->origin . '/' . ltrim($href, '/');
        }

        // Cards wrap a heading in a link; keep the heading text only.
        $text = trim(preg_replace('/(^|\s)#{1,6}\s/', ' ', $text));

        return " [{$text}](" . str_replace([' ', ')'], ['%20', '%29'], $href) . ') ';
    }

    private function tidy(string $markdown): string
    {
        $lines = array_map(
            fn ($line) => trim(preg_replace(['/[ \t]+/', '/ ([.,;:!?])(?=\s|$)/'], [' ', '$1'], $line)),
            explode("\n", $markdown)
        );

        $markdown = preg_replace('/\n{3,}/', "\n\n", implode("\n", $lines));

        // Keep list items together.
        return trim(preg_replace('/^(- .*)\n\n(?=- )/m', "$1\n", $markdown));
    }
}
