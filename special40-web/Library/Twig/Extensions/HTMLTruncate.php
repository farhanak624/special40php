<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class HTMLTruncate, a Twig extension to safely truncate HTML strings.
 * @package Core\TwigExtensions
 * Usage: {{ html_content|safe_truncate(100) }}, where 100 is the number of characters to truncate.
 */

class HTMLTruncate extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('safe_truncate', [$this, 'safeTruncate'], ['is_safe' => ['html']]),
        ];
    }

    public function safeTruncate($html, $length): string
    {
        if (strlen(strip_tags($html)) <= $length) {
            return $html;
        }

        $truncated = '';
        $tags = [];

        preg_match_all('/<[^>]+>|[^<]+/', $html, $parts);
        $parts = $parts[0];

        foreach ($parts as $part) {
            if (strlen(strip_tags($truncated)) >= $length) {
                break;
            }

            if (preg_match('/^<([a-z]+)([^>]*?)>$/i', $part, $matches)) {
                $tags[] = $matches[1];
                $truncated .= $part;
            } elseif (preg_match('/^<\/([a-z]+)>$/i', $part, $matches)) {
                array_pop($tags);
                $truncated .= $part;
            } else {
                $truncated .= substr($part, 0, $length - strlen(strip_tags($truncated)));
            }
        }

        foreach (array_reverse($tags) as $tag) {
            $truncated .= "</$tag>";
        }

        return $truncated . '...';
    }
}