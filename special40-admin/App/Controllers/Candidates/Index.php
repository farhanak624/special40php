<?php

namespace App\Controllers\Candidates;

use App\Configs\Project;
use App\Controllers\AccessControls\UserOnly;
use App\Models\Candidates\Config;
use App\Models\Candidates\CUD;
use App\Models\Candidates\Export;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Followups;
use Library\Base\MongoDB\Logger;
use Library\Base\MongoDB\Notes;
use Library\Tools\Debug;
use Throwable;

class Index extends Controller
{
    use UserOnly;

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function indexAction(): void
    {
     
        $this->privileges = [
            'candidates' => [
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
        $data = (new \App\Models\Candidates\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['batches'] = (new \App\Models\Batch\View())->getByCondition([
            'status' => ['$in' => [
                \App\Models\Batch\Config::$status['active'],
                \App\Models\Batch\Config::$status['filled']
            ]]

        ]);
        $data['batchNames'] = (new \App\Models\Batch\View())->getBatchesIndexedById();
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/candidates/index.twig', $data);
    }


    /**
     * @throws Exception
     * @throws Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'candidates' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Candidates\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['notes'] = (new Notes())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/candidates/view.twig', $data);
    }
    public function agreementAction(): void
    {
        $this->privileges = [
            'candidates' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Candidates\View())->getByID($this->get['id']);
        View::renderTemplate('pages/candidates/agreement.twig', $data);
    }
    /**
     * @throws Exception
     */
    public function updateAction(): void
    {
        $this->privileges = [
            'candidates' => 'edit'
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
    public function changeStatusAction(): void
    {
        $this->privileges = [
            'candidates' => 'edit'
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

    public function sendWelcomeEmailAction(): void
    {
        $this->privileges = [
            'candidates' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $result = (new CUD())->sendWelcomeEmail($this->get['id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function sendConfirmationEmailAction(): void
    {
        $this->privileges = [
            'candidates' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $result = (new CUD())->sendConfirmationEmail($this->get['id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    public function addToBatchAction()
    {
        static::$ajaxRequest  = true;
        $this->postRequest = [
            'id' => "",
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->addToBatch($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function assignHandlerAction(): void
    {
        $this->privileges = [
            'candidates' => 'edit'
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

    public function addToCourseAction()
    {
        static::$ajaxRequest  = true;
        $this->postRequest = [
            'id' => "",
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->addToCourse($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }
    public function exportToExcelAction(){
        $this->privileges = [
            'students' => 'download'
        ];
        static::$ajaxRequest = true;
        $this->getRequest = [
            'filter' => "",
            'search' => "",
            'page' => "",
            'selectedColumns' => "required"
        ];
        $this->validateRequest();
        (new Export())->toExcel($this->get['selectedColumns'],$this->get['filter'],$this->get['search'],$this->get['page'], $this->get['limit'] ?? 1000);
    }


}