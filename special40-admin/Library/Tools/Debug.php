<?php

namespace Library\Tools;

class Debug
{

    public static function dump(array|string|object $data, bool $viewArrayAsJSON = true, bool $return = false)
    {

        ob_start();
        if ((is_array($data) || is_object($data)) && $viewArrayAsJSON) {
            $data = json_decode(json_encode($data), true);
            header('Content-Type: application/json');
            echo json_encode($data, JSON_PRETTY_PRINT);
        } else {
            echo '<pre>';
            print_r($data);
            echo '</pre>';
        }

        $output = ob_get_clean();
        if ($return) {
            return $output;
        } else {
            echo $output;
        }
    }

    public static function dumpAndDie(array|string|object $data, bool $viewArrayAsJSON = true): void
    {
        self::dump($data, $viewArrayAsJSON);
        die();
    }

    public static function log($data, $filename = 'debug.log', $label = '')
    {
        $logsDir = realpath(dirname($_SERVER['DOCUMENT_ROOT']))."/Logs";
        if (!is_dir($logsDir)) {
            mkdir($logsDir, 0755, true);
        }
        $file = $logsDir . '/' . $filename;
        $maxFileSize = 5 * 1024 * 1024; // 5 MB
        if (file_exists($file) && filesize($file) >= $maxFileSize) {
            $rotated = $logsDir . '/'
                . pathinfo($filename, PATHINFO_FILENAME)
                . '_' . date('Y-m-d_His') . '.log';
            rename($file, $rotated);
        }
        $entry = [
            'time'  => date('Y-m-d H:i:s'),
            'label' => $label,
            'data'  => $data,
        ];

        $json = json_encode($entry, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        file_put_contents($file, $json . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}