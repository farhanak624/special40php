<?php

namespace App\Controllers\EntrepreneurshipChallenge;

use App\Controllers\AccessControls\UserOnly;
use App\Models\EntrepreneurshipChallenge\CUD;
use App\ResponseCodes;
use Core\View;
use Exception;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;


class Dashboard extends \Core\Controller {

    use UserOnly;

    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function registerAction()
    {
        $id = JWTWrapper::getPayload()['id'];
        $data = (new \App\Models\EntrepreneurshipChallenge\View())->getOneByCondition([
            'customer' => $id,
        ]);
        $data['customer_details'] = (new \App\Models\Customers\View())->getOneByCondition([
            '_id' => new ObjectId($id)
        ]);
        View::renderTemplate('pages/entrepreneurship-challenge/register.twig',$data);
    }
}