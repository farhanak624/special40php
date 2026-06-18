<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class JSONPretty
 * @package Core\TwigExtensions
 * Usage: {{ json | json_pretty }}
 */
class JSONPretty extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('json_pretty', [$this, 'jsonPretty']),
        ];
    }

    public function jsonPretty($json): false|string
    {
        $decoded = json_decode($json, true);
        return json_encode($decoded, JSON_PRETTY_PRINT);
    }
}