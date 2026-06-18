<?php

namespace App\Models\QuizLeads;


use Library\Tools\Debug;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function create(array|string $data): string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $test = $data['test'];
        $testData = (new \App\Models\Quiz\View())->getById($data['test_id']);
        $passMark = $testData['pass_mark'];
        $testData = $testData['test'];
        $markScored = 0;
        $formattedTestData = [];
        foreach ($testData as $index => $item) {
            $id = $item['id'];
            $answer = "";
            $answerId = "";
            $question = $item['question'];
            $mcq = $item['mcq'];
            if($mcq == "yes"){
                foreach ($item['options'] as $option) {
                    if ($option['answer']) {
                        $answer = $option['option'];
                        $answerId = $option['id'];
                        break;
                    }
                }
            }

            $formattedTestData[$id] = [
                'id' => $id,
                'question' => $question,
                'mcq' => $mcq,
                'answer' => $answer,
                'answer_id' => $answerId,
                'mark' => $item['mark'],
                'options' => $item['options'] ?? [],
            ];
        }
        foreach ($test as $index => $item) {
            $id = $item['question'];
            $selectedAnswerId = $item['answer'];
            $selectedAnswerText = "";
            $mark = 0;
            $testDataItem = $formattedTestData[$id];
            $msq = $testDataItem['mcq'];
            if ($msq == "yes") {
                $options = $testDataItem['options'];
                if ($selectedAnswerId == $testDataItem['answer_id']) {
                    $mark = $testDataItem['mark'];
                    $markScored += $mark;
                }
                foreach ($options as $option) {
                    if ($option['id'] == $selectedAnswerId) {
                        $selectedAnswerText = $option['option'];
                        break;
                    }
                }
                $formattedTestData[$id]['selected_answer_id'] = $selectedAnswerId;
                $formattedTestData[$id]['selected_answer'] = $selectedAnswerText;
            }else{
                $formattedTestData[$id]['written_answer'] = $item['answer'];
            }

            $formattedTestData[$id]['mark'] = $testDataItem['mark'];
            $formattedTestData[$id]['mark_scored'] = $mark;
        }
        foreach ($formattedTestData as $index=> $item) {
            $item['selected_answer'] = $item['selected_answer'] ?? "";
            $item['mark'] = $item['mark'] ?? 0;
            if($item['mcq'] == "no" && isset($item['answer'])){
                unset($formattedTestData[$index]['answer']);
            }
            unset($formattedTestData[$index]['options']);
            unset($formattedTestData[$index]['answer_id']);
        }
        $testResultDataFormatted = [
            'name' => $data['name'],
            'email' => $data['email'],
            'contact_number' => $data['contact_number'],
            'qualification' => $data['qualification'],
            'graduation_year' => $data['graduation_year'],
            'course' => $data['course'],
            'interested' => $data['interested'],
            'test_id' => $data['test_id'],
            'result_data' => $formattedTestData,
            'pass_mark' => $passMark,
            'total_mark_scored' => $markScored,
            'title' => $data['title'],
        ];
        if($passMark <= $markScored){
            $testResultDataFormatted['result'] = 'passed';
        }else{
            $testResultDataFormatted['result'] = 'failed';
        }
        /*Debug::dumpAndDie($testResultDataFormatted);*/
        $result = parent::create($testResultDataFormatted);

        return $result;
    }
}