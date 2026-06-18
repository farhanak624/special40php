<?php

namespace Library\Twig\Extensions;

use Library\Tools\Debug;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class URLParamsParsing
 * @package Core\TwigExtensions
 * Usage: {{ data|dump_and_die }} or{{ null|dumb_and_die }}
 * Example:
 */
class DumbAndDie extends AbstractExtension {
    public function getFilters(): array {
        return [
            new TwigFilter('dumb_and_die', [$this, 'dumbAndDie']),
        ];
    }

    public function dumbAndDie($data = null) {
        if ($data !== null) {
            ob_end_clean();
            Debug::dumb($data);
        }else{
            ob_end_flush();
        }
        die();
    }
}