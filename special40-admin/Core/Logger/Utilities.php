<?php

namespace Core\Logger;

use Throwable;

trait Utilities
{
    function getExceptionTraceAsString(Throwable $e): string
    {
        $trace = $e->getTrace();
        $returnString = '';
        foreach ($trace as $index => $frame) {
            $args = '';
            if (isset($frame['args'])) {
                $argsArray = [];
                foreach ($frame['args'] as $arg) {
                    if (is_string($arg)) {
                        $argsArray[] = "'" . $arg . "'";
                    } elseif (is_array($arg)) {
                        $argsArray[] = 'Array';
                    } elseif (is_null($arg)) {
                        $argsArray[] = 'NULL';
                    } elseif (is_bool($arg)) {
                        $argsArray[] = ($arg) ? 'true' : 'false';
                    } elseif (is_object($arg)) {
                        $argsArray[] = get_class($arg);
                    } elseif (is_resource($arg)) {
                        $argsArray[] = get_resource_type($arg);
                    } else {
                        $argsArray[] = $arg;
                    }
                }
                $args = join(', ', $argsArray);
            }

            $returnString .= sprintf(
                "#%d %s(%d): %s%s%s(%s)"."</br>",
                $index,
                $frame['file'] ?? '[internal function]',
                $frame['line'] ?? 0,
                $frame['class'] ?? '',
                $frame['type'] ?? '',
                $frame['function'] ?? '',
                $args
            );
        }
        return $returnString;
    }
}