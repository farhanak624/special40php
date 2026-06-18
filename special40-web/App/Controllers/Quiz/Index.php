<?php

namespace App\Controllers\Quiz;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Quiz\CUD;
use App\ResponseCodes;
use Core\View;
use Exception;
use Library\Tools\Debug;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

use Dompdf\Dompdf;

class Index extends \Core\Controller
{

    use PublicAccess;

    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function quizAction()
    {
        $this->getRequest = [
            'test' => 'required'
        ];
        $this->validateRequest();
        $data = (new \App\Models\Quiz\View())->getByID($this->get['test']);

        View::renderTemplate('pages/quiz/quiz.twig', $data);
    }

    /**
     * @throws Exception
     */
    /* public function quizSubmitAction(){
          static::$ajaxRequest = true;
          $this->postRequest = [
              'data' => 'required'
          ];
          $this->validateRequest();

          $data = (new \App\Models\QuizLeads\CUD())->create($this->post['data']);
         echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
      }*/
    /* public function quizSubmitAction()
     {
         static::$ajaxRequest = true;
         $this->postRequest = [
             'data' => 'required'
         ];
         $this->validateRequest();
         $data = json_decode(htmlspecialchars_decode($this->post['data']), true);
         $test = $data['test'];
         $testDataRaw = (new \App\Models\Quiz\View())->getById($data['test_id']);
         $passMark = $testDataRaw['pass_mark'];
         $totalMark = 0;
         $markScored = 0;
         foreach ($testDataRaw['test'] as $q) {
             $totalMark += $q['mark'];
         }
         foreach ($test as $item) {
             foreach ($testDataRaw['test'] as $q) {
                 if ($q['id'] == $item['question'] && $q['mcq'] == 'yes') {
                     foreach ($q['options'] as $option) {
                         if ($option['id'] == $item['answer'] && $option['answer']) {
                             $markScored += $q['mark'];
                         }
                     }
                 }
             }
         }
         $_SESSION['quiz_result'] = [
             'scored' => $markScored,
             'total' => $totalMark,
             'status' => $markScored >= $passMark ? 'passed' : 'failed',
         ];
         $quizModel = new \App\Models\QuizLeads\CUD();
         $resultId = $quizModel->create($this->post['data']);
         echo static::generateResponseJson(ResponseCodes::$success['code'], $resultId);
     }*/

    public function quizSubmitAction()
    {
        static::$ajaxRequest = true;

        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();

        $data = json_decode(htmlspecialchars_decode($this->post['data']), true);
        $test = $data['test'];
        $testDataRaw = (new \App\Models\Quiz\View())->getById($data['test_id']);
        $passMark = $testDataRaw['pass_mark'];
        $totalMark = 0;
        $markScored = 0;
        $questionResults = [];

        foreach ($testDataRaw['test'] as $q) {
            $totalMark += $q['mark'];
        }

        foreach ($test as $item) {
            foreach ($testDataRaw['test'] as $q) {
                if ($q['id'] == $item['question']) {
                    $correctAnswer = '';
                    $selectedAnswer = '';
                    $isCorrect = false;

                    if ($q['mcq'] == 'yes' && isset($q['options']) && is_array($q['options'])) {
                        foreach ($q['options'] as $option) {
                            if ($option['answer']) {
                                $correctAnswer = $option['option'];
                            }
                            if ($option['id'] == $item['answer']) {
                                $selectedAnswer = $option['option'];
                                if ($option['answer']) {
                                    $markScored += $q['mark'];
                                    $isCorrect = true;
                                }
                            }
                        }
                    } else {
                        $selectedAnswer = $item['answer'];
                        $correctAnswer = '(Written Response)';
                        $isCorrect = false;
                    }

                    $questionResults[] = [
                        'question' => $q['question'],
                        'question_sub_img' => $q['question_sub_img'] ?? null,
                        'correct_answer' => $correctAnswer,
                        'selected_answer' => $selectedAnswer,
                        'is_correct' => $isCorrect
                    ];
                }
            }
        }
        $_SESSION['quiz_result'] = [
            'scored' => $markScored,
            'total' => $totalMark,
            'status' => $markScored >= $passMark ? 'passed' : 'failed',
            'name' => $data['name'],
            'email' => $data['email'],
            'contact_number' => $data['contact_number'],
            'qualification' => $data['qualification'],
            'graduation_year' => $data['graduation_year'],
            'course' => $data['course'],
            'interested' => $data['interested'],
            'details' => $questionResults,
        ];
        $quizModel = new \App\Models\QuizLeads\CUD();
        $resultId = $quizModel->create($this->post['data']);

        echo static::generateResponseJson(ResponseCodes::$success['code'], $resultId);
    }


    public function thankYouAction()
    {
        $this->getRequest = [
            'test' => 'required'
        ];
        $this->validateRequest();
        View::renderTemplate('pages/quiz/thank-you.twig', [
            'session' => $_SESSION,
            'test' => $this->get['test']
        ]);
    }

    public function printReportAction()
    {
        $this->getRequest = [
            'test' => 'required'
        ];
        $this->validateRequest();
        $testDataRaw = (new \App\Models\QuizLeads\View())->getById($this->get['test']);
        $quizId = $testDataRaw['test_id'] ?? null;
        $quizData = (new \App\Models\Quiz\View())->getById($quizId);
        $totalMark = $quizData['total_mark'] ?? 0;
        $quizData = $quizData['test'] ?? [];
        $quizData = array_column($quizData, 'question_sub_img', 'id');
        /*Debug::dumpAndDie($quizData);*/
        $markScored = $testDataRaw['total_mark_scored'] ?? 0;
        $passMark = $testDataRaw['pass_mark'] ?? 0;
        $status = $markScored >= $passMark ? 'passed' : 'failed';

        $html = View::getHTML('pages/quiz/print.twig',['session' => [
            'quiz_result' => [
                'scored' => $markScored,
                'total' => $totalMark,
                'status' =>$status,
                'name' => $testDataRaw['name'] ?? 'N/A',
                'email' => $testDataRaw['email'] ?? 'N/A',
                'contact_number' => $testDataRaw['contact_number'] ?? 'N/A',
                'details' => $testDataRaw['result_data'] ?? [],
                'quiz' => $quizData,
            ]
        ]]);
        $mpdf = new \Mpdf\Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'tempDir' => '/var/www/special40/website/tmp',
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_left' => 10,
            'margin_right' => 10,
            'default_font' => 'arial'
        ]);

// Add HTML to PDF
        $mpdf->WriteHTML($html);

// Output the PDF
        $mpdf->Output('quiz_results.pdf', 'I');
    }


}