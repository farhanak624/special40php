<?php

namespace Library\Base\MongoDB;

class Export
{
    public Config $config;

    /**
     * View constructor.
     *
     * @param Config $config Configuration instance.
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }
    public function toExcel(string $selectedColumns, string $filter, string $search, string $page): void
    {
        $data = (new View($this->config))->getAll($filter, $search, $page)['data'];
        $selectedColumns = json_decode(base64_decode($selectedColumns), true);
        $selectedColumns = array_values($selectedColumns);
        $headings = [];
        $exportMap = $this->config::$exportMap;
        foreach ($selectedColumns as $key => $value) {
            $headings[] = $exportMap[$value];
        }
        $sectionName = $this->config::$sectionName;
        $filename = $sectionName . date('Y-m-d H:i:s') . '.xls';
        header("Content-Disposition: attachment; filename=\"$filename\"");
        header("Content-Type: application/vnd.ms-excel");
        /* echo html table */
        echo '<table>';
        echo '<tr>';
        foreach ($headings as  $value) {
            echo '<th>' . $value . '</th>';
        }
        echo '</tr>';
        $handlers = (new \App\Models\Users\View())->getByCondition([]);
        $handlers = array_column($handlers, null, '_id');
        foreach($data as $index => $item){
            if(empty($item['handler'])){
                continue;
            }
            $data[$index]['handler'] = $handlers[$item['handler']]['name'];
        }

        foreach ($data as $row) {
            echo '<tr>';
            foreach ($selectedColumns    as $value) {
                $rowValue = $row[$value] ?? '';
                echo '<td>' . $rowValue . '</td>';
            }
            echo '</tr>';
        }
        echo '</table>';

    }
}