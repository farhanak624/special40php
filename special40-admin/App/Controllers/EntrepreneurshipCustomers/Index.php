<?php

namespace App\Controllers\EntrepreneurshipCustomers;

use App\Controllers\AccessControls\UserOnly;
use App\Models\EntrepreneurshipCustomers\Config;
use App\Models\EntrepreneurshipCustomers\CUD;
use App\Models\EntrepreneurshipCustomers\Export;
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
        $data = (new \App\Models\EntrepreneurshipCustomers\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        $data['batches'] = (new \App\Models\Batch\View())->getBatchesIndexedById();
        View::renderTemplate('pages/entrepreneurship-challenge/customers/index.twig', $data);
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