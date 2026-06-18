<?php

namespace App\Controllers\OnlineStudents;

use App\Controllers\AccessControls\UserOnly;
use App\Models\OnlineStudents\Config;
use App\Models\OnlineStudents\CUD;
use App\Models\OnlineStudents\Export;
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
            'course-manager' => "online-students"
        ];

        $this->getRequest = [
            'filter' => "",
            'page' => "",
            'search' => "",
            'limit' => ''
        ];
        $this->validateRequest();
        $data = (new \App\Models\OnlineStudents\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        $data['batches'] = (new \App\Models\Batch\View())->getBatchesIndexedById();
        View::renderTemplate('pages/online-students/index.twig', $data);
    }



    /**
     * @throws Exception
     * @throws Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'course-manager' => "online-students"
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\OnlineStudents\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['notes'] = (new Notes())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/online-students/view.twig', $data);
    }

    /**
     * @throws Exception
     */
    public function changeStatusAction(): void
    {
        $this->privileges = [
            'course-manager' => "online-students"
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
    public function exportToExcelAction(){
        $this->privileges = [
            'course-manager' => "online-students"
        ];
        static::$ajaxRequest = true;
        $this->getRequest = [
            'filter' => "",
            'search' => "",
            'page' => "",
            'selectedColumns' => "required"
        ];
        $this->validateRequest();
        (new Export())->toExcel($this->get['selectedColumns'],$this->get['filter'],$this->get['search'],$this->get['page']);
    }

}