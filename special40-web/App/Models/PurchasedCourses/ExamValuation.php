<?php

namespace App\Models\PurchasedCourses;

use Exception;
use Library\Databases\MongoDB\Wrapper;
use Library\Tools\JWTWrapper;

class ExamValuation
{
    /**
     * @throws Exception
     */
    public function doValuation(array $submittedData): array
    {
        $exam = json_decode(htmlspecialchars_decode($submittedData['data']), true);
        $purchasedCourse = (new View())->getByID($submittedData['purchased_course']);
        $examData = (new \App\Models\Courses\View())->getExam($submittedData['course'], $submittedData['module'], $submittedData['unit']);
        $mark = 0;
        $totalMarks = 0;
        foreach ($examData as $item) {
            $question = $item['question'];
            $answer = $item['answer'];
            $userAnswer = $exam[$question];
            if ($answer == $userAnswer) {
                $mark = $mark + 1;
            }
            $totalMarks = $totalMarks + 1;
        }
        $checkPassed = false;
        if ($mark >= ($totalMarks / 2)) {
            $checkPassed = true;
        }

        $moduleId = $submittedData['module'];
        $unitId = $submittedData['unit'];

        $examPath = ['progress', 'modules', $moduleId, 'units', $unitId];
        $unitRef = $this->ensurePathExists($purchasedCourse, $examPath);
        if (!isset($unitRef['exam_score'])) {
            $unitRef['exam_score'] = 0;
        }
        $currentMark = $unitRef['exam_score'];

        if ($mark > $currentMark) {
            $updateData = [
                'progress.modules.' . $moduleId . '.units.' . $unitId. '.exam_score' => $mark,
                'progress.modules.' . $moduleId . '.units.' . $unitId . '.exam_passed' => $checkPassed
            ];
            (new CUD())->update(
                $purchasedCourse['_id'],
                $updateData
            );
        }
        return [
            'passed' => $checkPassed,
            'mark_scored' => $mark,
            'total' => $totalMarks
        ];
    }


    private function ensurePathExists(&$array, $path, $default = [])
    {
        foreach ($path as $key) {
            if (!isset($array[$key]) || !is_array($array[$key])) {
                $array[$key] = [];
            }
            $array = &$array[$key];
        }
        return $array;
    }


}