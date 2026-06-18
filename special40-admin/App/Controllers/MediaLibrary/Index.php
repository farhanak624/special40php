<?php
namespace App\Controllers\MediaLibrary;

use App\Controllers\AccessControls\UserOnly;
use App\Models\MediaLibrary\CUD;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;


class Index extends Controller
{

    use UserOnly;

    /**
     * @throws Exception
     */
    public function indexAction() {
        $this->privileges = [
            'media-library' => 'view-all'
        ];
        $data = (new \App\Models\MediaLibrary\View())->getAll();
        View::renderTemplate('pages/media-library/index.twig',$data);
    }


    /**
     * @throws Exception
     */
    public function createAction(){
        $this->privileges = [
            'media-library' => 'add'
        ];
        static::$ajaxRequest = true;
        $this->filesRequest = [
            'image' => "required",
        ];
        $this->postRequest = [
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new CUD())->uploadImageToCDN($this->post['data'], $this->files['image']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);

    }



}