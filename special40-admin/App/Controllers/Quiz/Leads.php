<?php

namespace App\Controllers\Quiz;

use App\Controllers\AccessControls\UserOnly;
use App\Models\QuizLeads\Config;
use App\Models\QuizLeads\CUD;
use App\Models\QuizLeads\Export;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Followups;
use Library\Base\MongoDB\Logger;
use Library\Base\MongoDB\Notes;
use Throwable;

class Leads extends Controller
{
    use UserOnly;

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function indexAction(): void
    {
        $this->privileges = [
            'quiz' => [
                'or' => ['view-all','view-assigned']
            ]
        ];

        $this->getRequest = [
            'filter' => "",
            'page' => "",
            'search' => "",
            'limit' => ''
        ];
        $this->validateRequest();
        $data = (new \App\Models\QuizLeads\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/quiz/leads/index.twig', $data);
    }

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'quiz' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\QuizLeads\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/quiz/leads/view.twig', $data);
    }



    /**
     * @throws Exception
     */
    public function updateAction(): void
    {
        $this->privileges = [
            'quiz' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
            'id' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->update($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }
    /**
     * @throws Exception
     */
    public function assignHandlerAction(): void
    {
        $this->privileges = [
            'leads' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            "data" => "required-json"
        ];
        $this->validateRequest();
        $data = json_decode(htmlspecialchars_decode($this->post['data']), true);
        $data['designation'] = $data['designation'] ?? 'handler';
        $this->post['data'] = json_encode($data);
        $result = (new CUD())->assignStaff($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }
    /**
     * @throws Exception
     */
    public function changeStatusAction(): void
    {
        $this->privileges = [
            'quiz' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new CUD())->changeStatus($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }
    public function convertToCandidateAction(): void
    {
        $this->privileges = [
            'quiz' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $result = (new CUD())->convertToCandidate($this->post['id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }
    public function exportToExcelAction()
    {
        $this->privileges = [
            'quiz' => 'download'
        ];
        static::$ajaxRequest = true;
        $this->getRequest = [
            'filter' => "",
            'search' => "",
            'page' => "",
            'selectedColumns' => "required"
        ];
        $this->validateRequest();
        (new Export())->toExcel($this->get['selectedColumns'], $this->get['filter'], $this->get['search'], $this->get['page']);
    }

}