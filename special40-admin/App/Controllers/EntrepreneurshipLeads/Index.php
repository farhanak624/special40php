<?php

namespace App\Controllers\EntrepreneurshipLeads;

use App\Controllers\AccessControls\UserOnly;
use App\Models\EntrepreneurshipLeads\Config;
use App\Models\EntrepreneurshipLeads\CUD;
use App\Models\EntrepreneurshipLeads\Export;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Followups;
use Library\Base\MongoDB\Logger;
use Library\Base\MongoDB\Notes;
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
            'entrepreneurship-challenge' => [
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
        $data = (new \App\Models\EntrepreneurshipLeads\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/entrepreneurship-challenge/leads/index.twig', $data);
    }

    /**
     * @throws Exception
     * @throws Throwable
     */

    public function addAction(): void
    {
        $this->privileges = [
            'entrepreneurship-challenge' => 'add'
        ];
        View::renderTemplate('pages/entrepreneurship-challenge/leads/create.twig');
    }


    /**
     * @throws Exception
     * @throws Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'entrepreneurship-challenge' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\EntrepreneurshipLeads\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['notes'] = (new Notes())->get($data['sectionName'], $this->get['id']);
        $data['followups'] = (new Followups())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/entrepreneurship-challenge/leads/view.twig', $data);
    }

    /**
     * @throws Exception
     */
    public function createAction(): void
    {
        $this->privileges = [
            'entrepreneurship-challenge' => 'add'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new CUD())->create($this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function updateAction(): void
    {
        $this->privileges = [
            'entrepreneurship-challenge' => 'edit'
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
            'entrepreneurship-challenge' => 'edit'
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
            'entrepreneurship-challenge' => 'edit'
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
    /**
     * @throws Exception
     */
    public function exportToExcelAction(){
        $this->privileges = [
            'entrepreneurship-challenge' => 'download'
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