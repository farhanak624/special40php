<?php

namespace Library\Twig\Extensions;

use Library\Tools\Debug;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class URLParamsParsing
 * @package Core\TwigExtensions
 * Usage: {{ data|dump_and_die }} or{{ null|dump_and_die }}
 * Example:
 */
class DumpAndDie extends AbstractExtension {
    public function getFilters(): array {
        return [
            new TwigFilter('dump_and_die', [$this, 'dumpAndDie']),
        ];
    }

    public function dumpAndDie($data = null) {
        if ($data !== null) {
            ob_end_clean();
            Debug::dump($data);
        }else{
            ob_end_flush();
        }
        die();
    }
}