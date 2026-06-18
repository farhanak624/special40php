<?php

namespace App\Models\OnlineStudents;

use App\Models\OnlineStudents\Config;
use Library\Tools\Debug;

class Export extends \Library\Base\MongoDB\Export
{
    public function __construct()
    {
        $this->config = new Config();
    }
    public function toExcel(string $selectedColumns, string $filter, string $search, string $page): void
    {
        $data = (new View($this->config))->getAll($filter, $search, $page)['data'];
        $selectedColumns = json_decode(base64_decode($selectedColumns), true);
        $selectedColumns = array_values($selectedColumns);

        $exportMap = $this->config::$exportMap;
        $sectionName = $this->config::$sectionName;
        $filename = $sectionName . ' ' . date('Y-m-d H:i:s') . '.xls';

        $headings = [];
        foreach ($selectedColumns as $colKey) {
            $headings[] = $exportMap[$colKey] ?? $colKey;
        }

        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Content-Type: application/vnd.ms-excel");

        echo '<table>';
        echo '<tr>';
        foreach ($headings as $heading) {
            echo '<th>' . htmlspecialchars($heading) . '</th>';
        }
        echo '</tr>';

        $handlers = (new \App\Models\Users\View())->getByCondition([]);
        $handlers = array_column($handlers, null, '_id');
        foreach ($data as $index => $item) {
            if (!empty($item['handler']) && isset($handlers[$item['handler']])) {
                $data[$index]['handler'] = $handlers[$item['handler']]['name'];
            }
        }

        $getNestedValue = function ($array, $key) {
            if (strpos($key, '.') === false) {
                return $array[$key] ?? '';
            }
            $keys = explode('.', $key);
            $value = $array;
            foreach ($keys as $k) {
                if (is_array($value) && isset($value[$k])) {
                    $value = $value[$k];
                } else {
                    return '';
                }
            }
            return $value;
        };

        foreach ($data as $row) {
            echo '<tr>';
            foreach ($selectedColumns as $colKey) {
                $cellValue = $getNestedValue($row, $colKey);
                if (is_array($cellValue)) {
                    $cellValue = json_encode($cellValue);
                }
                echo '<td>' . htmlspecialchars($cellValue) . '</td>';
            }
            echo '</tr>';
        }

        echo '</table>';
    }


}