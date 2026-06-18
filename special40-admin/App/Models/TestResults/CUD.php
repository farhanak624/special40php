<?php

namespace App\Models\TestResults;


use Library\Tools\Debug;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function changeStatus(string $id, string $statusData, string $nonObjectIdField = "id"): bool
    {

        $result = parent::changeStatus($id, $statusData, $nonObjectIdField);
        $status = json_decode(htmlspecialchars_decode($statusData), true)['status'];
        if($status == "passed"){
            $testData = (new View())->getById($id);
            $candidateData = [
                "name" => $testData['name'],
                "email" => $testData['email'],
                "contact_number" => $testData['contact_number'],
                "test_id" => $testData['_id'],
                "test_mark" => $testData['total_mark_scored'],
                "test_title" => $testData['title'],
            ];
            $candidateId = (new \App\Models\Candidates\CUD())->create(json_encode($candidateData));
            parent::update($id, json_encode(["candidate" => $candidateId]));
        }
        return $result;
    }

    public function update(string $id, array|string $data, string $logTitle = "update", bool $upsert = false, bool $createLog = true): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $newTestData = array_column($data['test'], null, 'id');
        unset($data['test']);

        $testResultData = (new View())->getById($id);
        $testDataInDb = $testResultData['result_data'];
        foreach ($newTestData as $questionId => $item) {
            if (isset($testDataInDb[$questionId])) {
                $testDataInDb[$questionId]['mark_scored'] = (float)$item['mark'];
            }
        }
        $data['result_data'] = $testDataInDb;
        $data['total_mark_scored'] = array_sum(array_column($testDataInDb, 'mark_scored'));


        $result =  parent::update($id, json_encode($data), $logTitle, $upsert, false);
        $passMark = (new \App\Models\Tests\View())->getById($testResultData['test_id'])['pass_mark'];
        if($data['total_mark_scored'] >= $passMark){
            static::changeStatus($id, json_encode([
                'status' => 'passed',
            ]));
        }
        return $result;
    }


}