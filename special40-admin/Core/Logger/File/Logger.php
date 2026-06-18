<?php

namespace Core\Logger\File;

abstract Class Logger {

    public $logType;
    public $responsecode;
    public $responseMessage;
    public $responseTrace;
    public string $client = 'public';
    public $url;
    public $requests;
    public $clientInfo;

    // public $domain = $_SERVER['SERVER_NAME'];
   

    public function getExceptionTraceAsString($exception): string
    {
        $rtn = "";
        $count = 0;
        foreach ($exception->getTrace() as $frame) {
            $args = "";
            if (isset($frame['args'])) {
                $args = array();
                foreach ($frame['args'] as $arg) {
                    if (is_string($arg)) {
                        $args[] = "'" . $arg . "'";
                    } elseif (is_array($arg)) {
                        $args[] = "Array";
                    } elseif (is_null($arg)) {
                        $args[] = 'NULL';
                    } elseif (is_bool($arg)) {
                        $args[] = ($arg) ? "true" : "false";
                    } elseif (is_object($arg)) {
                        $args[] = get_class($arg);
                    } elseif (is_resource($arg)) {
                        $args[] = get_resource_type($arg);
                    } else {
                        $args[] = $arg;
                    }
                }
                $args = join(", ", $args);
            }
            $rtn .= sprintf("#%s %s(%s): %s(%s)\n",
                    $count,
                    $frame['file'] ?? " ",
                    $frame['line'] ?? " ",
                    $frame['function'] ?? " ",
                    $args);
            $count++;
        }
        return $rtn;
    }

}
