<?php

namespace App\Controllers\PlacementFeedbacks;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\Batch\Config;
use App\Models\PlacementFeedbacks\CUD;
use App\ResponseCodes;
use Core\View;
use Exception;


class Index extends \Core\Controller {

    use PublicAccess;

    /**
     * @throws Exception
     * @throws \Throwable
     */

    public function indexAction()
    {
        $data['batches'] = (new \App\Models\Batch\View())->getByCondition([
            'status' => Config::$status['active']
        ]);
       View::renderTemplate('pages/placement-feedback.twig', $data);
    }

    /**
     * @throws Exception
     */
    public function createAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->insert($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$result);
    }
    
}    