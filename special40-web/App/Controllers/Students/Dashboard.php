<?php

namespace App\Controllers\Students;

use App\Controllers\AccessControls\UserOnly;
use App\Models\Students\CUD;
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
        $data = (new \App\Models\Students\View())->getOneByCondition([
            'student' => $id,
        ]);
        $data['student_details'] = (new \App\Models\Students\View())->getOneByCondition([
            '_id' => new ObjectId($id)
        ]);
        View::renderTemplate('pages/student.twig',$data);
    }
}