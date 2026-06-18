<?php

namespace App\Controllers\Students;

use App\Controllers\AccessControls\UserOnly;
use App\Models\Students\Config;
use App\Models\Students\CUD;
use App\Models\Students\Export;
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
            'students' => [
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
        $data = (new \App\Models\Students\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        $data['batches'] = (new \App\Models\Batch\View())->getBatchesIndexedById();
        View::renderTemplate('pages/students/index.twig', $data);
    }



    /**
     * @throws Exception
     * @throws Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'students' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Students\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['notes'] = (new Notes())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/students/view.twig', $data);
    }

    public function certificateDetailsIndexAction(): void
    {
        $this->privileges = [
            'students' => [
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
        $data = (new \App\Models\Students\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$certificateDetailsExportMap;
        $data['batches'] = (new \App\Models\Batch\View())->getBatchesIndexedById();
        View::renderTemplate('pages/students/certificate-details/index.twig', $data);
    }

    public function certificateDetailsViewAction(): void
    {
        $this->privileges = [
            'students' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Students\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['notes'] = (new Notes())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/students/certificate-details/view.twig', $data);
    }


    /**
     * @throws Exception
     */
    public function updateAction(): void
    {
        $this->privileges = [
            'students' => 'edit'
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


    public function sendProfileFormLinkAction(){
        $this->privileges = [
            'students' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'batch_id' => "required",
        ];
        $this->validateRequest();
        $result = (new CUD())->sendProfileFormLink($this->post['batch_id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    /**
     * @throws Exception
     */
    public function changeStatusAction(): void
    {
        $this->privileges = [
            'students' => 'edit'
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
        (new Export())->toExcel($this->get['selectedColumns'],$this->get['filter'],$this->get['search'],$this->get['page']);
    }

}