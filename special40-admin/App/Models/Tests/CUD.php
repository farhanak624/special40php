<?php

namespace App\Models\Tests;


use Library\Base\MongoDB\Logger;
use Library\Tools\JWTWrapper;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function create($data): string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $test = $data['test'];
        foreach ($test as $index => $value) {
            $data['test'][$index]['id'] = $index . uniqid();
            if ($value['mcq'] != 'yes') {
                if(isset($data['test'][$index]['options'])){
                    unset($data['test'][$index]['options']);
                }
                continue;
            }
            $options = [
                [
                    'option' => $value['answer'],
                    'answer' => true,
                    'id' => $index . uniqid()
                ],
                [
                    'option' => $value['option1'],
                    'answer' => false,
                    'id' => $index  . uniqid()
                ],
                [
                    'option' => $value['option2'],
                    'answer' => false,
                    'id' => $index . uniqid()
                ],
                [
                    'option' => $value['option3'],
                    'answer' => false,
                    'id' => $index  . uniqid()
                ],
            ];
            $data['test'][$index]['mark'] = (float)$value['mark'];
            $data['test'][$index]['options'] = $options;
            unset($data['test'][$index]['option1']);
            unset($data['test'][$index]['option2']);
            unset($data['test'][$index]['option3']);
            unset($data['test'][$index]['answer']);
        }
        $data['total_mark'] = (float)$data['total_mark'];
        $data['pass_mark'] = (float)$data['pass_mark'];
        return parent::create($data);
    }

    public function update(string $id, array|string $data, string $logTitle = "update", bool $upsert = false, bool $createLog = true): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $test = $data['test'];
        foreach ($test as $index => $value) {
            $questionId = $value['id'] ?? "";
            if($questionId == ''){
                $questionId = uniqid();
            }
            $data['test'][$index]['id'] = $questionId;
            $data['test'][$index]['mark'] = (float)$value['mark'];
            if ($value['mcq'] != 'yes') {
                if(isset($data['test'][$index]['options'])){
                    unset($data['test'][$index]['options']);
                }
                continue;
            }
            foreach ($value['options'] as $optionIndex => $option) {
                $optionId = $option['id'] ?? "";
                if($optionId == ''){
                    $optionId = uniqid();
                }
                $data['test'][$index]['options'][$optionIndex]['id'] = $optionId;
            }
        }
        $data['total_mark'] = (float)$data['total_mark'];
        $data['pass_mark'] = (float)$data['pass_mark'];
        $oldData = (new View())->getByID($id);

        $return = parent::update(id: $id, data: $data, logTitle: $logTitle, upsert: $upsert, createLog: false);

        /*if ($return) {
            $this->createLog($id,  $oldData, $data);
        }*/
        return $return;
    }

    private function createLog(string $id, array $oldData, array $newData): void
    {
        $changes = [];
        $stringData = ['title', 'total_mark', 'pass_mark'];
        foreach ($stringData as $data) {
            if ($oldData[$data] != $newData[$data]) {
                $changes[] = $data.'::Changed  from ' . $oldData[$data] . ' to ' . $newData[$data];
            }
        }
        $test = $newData['test'];
        foreach ($test as $index => $value) {
            $oldQuestion = $oldData['test'][$index] ?? [];
            $newQuestion = $newData['test'][$index] ?? [];
            if($oldQuestion == []){
                $changes[] = 'Added question '.$newQuestion['question'];
                continue;
            }
            $questionChanges = "";
            if ($oldQuestion['question'] != $newQuestion['question']) {
                $questionChanges .= 'Changed question from ' . $oldQuestion['question'] . ' to ' . $newQuestion['question'].",";
            }
            if ($oldQuestion['mark'] != $newQuestion['mark']) {
                $questionChanges .= 'Changed mark from ' . $oldQuestion['mark'] . ' to ' . $newQuestion['mark'].",";
            }
            if ($oldQuestion['mcq'] != $newQuestion['mcq']) {
                $questionChanges .= 'Changed mcq from ' . $oldQuestion['mcq'] . ' to ' . $newQuestion['mcq'].",";
            }
            if($newData['test'][$index]['mcq'] != 'yes'){
                $changes[] = 'Question '.$newQuestion['question'].", changes are as follows : ".$questionChanges;
                continue;
            }else{
                $oldOptions = $oldQuestion['options'] ?? [];
                $newOptions = $newQuestion['options'] ?? [];
                If($oldOptions[0]['option'] != $newOptions[0]['option']){
                    $questionChanges  .= "Changed answer from " . $oldOptions[0]['option'] . ' to ' . $newOptions[0]['option'].",";
                }
                foreach ($newOptions as $optionIndex => $option) {
                    $oldOption = $oldOptions[$optionIndex] ?? [];
                    $optionChanges = "";
                    if ($oldOption['option'] != $option['option']) {
                        $optionChanges  .= "Changed option from " . $oldOption['option'] . ' to ' . $option['option']."</li>";
                    }
                    if ($optionChanges != "") {
                        $questionChanges  .= $optionChanges;
                    }
                }
            }
            if ($questionChanges != "") {
                $changes[] = 'Question '.$newQuestion['question'].", changes are as follows : ".$questionChanges;

            }
        }
        if (!empty($changes)) {
            (new Logger())->insert(
                section: $this->config::$sectionName,
                sectionID: $id,
                type: 'update',
                title: 'Updated',
                logData: $changes,
                user: JWTWrapper::getPayload()['id']
            );
        }

    }



}