<?php

namespace App\Controllers\Coupons;

use App\Controllers\AccessControls\UserOnly;
use App\Models\Coupons\Config;
use App\Models\Coupons\CUD;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Logger;


class Index extends Controller
{

    use UserOnly;


    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function indexAction(): void
    {
        $this->privileges = [
            'coupons' => [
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
        $data = (new \App\Models\Coupons\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/coupons/index.twig', $data);
    }

    /**
     * @throws Exception
     * @throws \Throwable
     */

    public function addAction(): void
    {
        $this->privileges = [
            'coupons' => 'add'
        ];
        View::renderTemplate('pages/coupons/create.twig');
    }


    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'coupons' => 'edit'
        ];
       $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Coupons\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/coupons/view.twig', $data);
    }

    /**
     * @throws Exception
     */
    public function createAction(): void
    {
        $this->privileges = [
            'coupons' => 'add'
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
            'coupons' => 'edit'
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
            'coupons' => 'edit'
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



}