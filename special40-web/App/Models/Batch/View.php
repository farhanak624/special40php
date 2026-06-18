<?php

namespace App\Models\Batch;


use App\Models\Batch\Config;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }
    public function getBatchesIndexedById(){
        $batches = parent::getByCondition([]);
        $returnData = [];
        foreach ($batches as $batch) {
            $returnData[$batch['id']] = $batch;
        }
        return $returnData;
    }

    public function getCountsByStatus(): array
    {
        $pipeline = [
            [
                '$group' => [
                    '_id' => '$status',
                    'count' => [
                        '$sum' => 1
                    ]
                ]
            ]
        ];
        $data = parent::aggregate($pipeline);
        $result = [];
        $statusArray = array_flip(Config::$status);
        $total = 0;
        foreach ($data as $item) {
            $status = $statusArray[$item['_id']];
            $result[$status] = $item['count'];
            $total += $item['count'];
        }
        $result['total'] = $total;
        foreach (Config::$status as $key => $value) {
            if (!isset($result[$key])) {
                $result[$key] = 0;
            }
        }
        return $result;
    }

}