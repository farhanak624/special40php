<?php

namespace Library\Twig\Extensions;



use Twig\Extension\ExtensionInterface;
use Twig\Extension\GlobalsInterface;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Class UniqueId, A Twig Extension to generate a unique identifier.
 * @package Core\TwigExtensions
 * Usage: {{ uniqueId }} or {{ uniqueId() }}
 */
class UniqueId  implements   GlobalsInterface, ExtensionInterface
{
    public function getGlobals(): array
    {
        return [
            'uniqueId' => uniqid()
        ];
    }

    public function getFunctions(): array
    {
        return [
            new TwigFunction('uniqueId', [$this, 'createUniqueId']),
        ];
    }

    public function createUniqueId(): string
    {
        return uniqid();
    }

    public function getTokenParsers(): array
    {
        return [];
    }

    public function getNodeVisitors(): array
    {
        return [];
    }

    public function getFilters(): array
    {
        return [
            new TwigFilter('uniqueId', [$this, 'createUniqueId']),
        ];
    }

    public function getTests(): array
    {
        return [];
    }

    public function getOperators(): array
    {
        return [[],[]];
    }
}
