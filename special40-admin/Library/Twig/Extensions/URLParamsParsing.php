<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class URLParamsParsing
 * @package Core\TwigExtensions
 * Usage: {{ url | parse_url_params }}
 * Example: {{ 'https://example.com/?page=2&limit=10' | parse_url_params }}, will return ['page' => 2, 'limit' => 10]
 */
class URLParamsParsing extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('parse_url_params', [$this, 'parseUrlParams']),
        ];
    }

    public function parseUrlParams($url): array
    {
        $parsedUrl = parse_url($url);
        if (!isset($parsedUrl['query'])) return [];

        parse_str($parsedUrl['query'], $params);
        return $params;
    }
}