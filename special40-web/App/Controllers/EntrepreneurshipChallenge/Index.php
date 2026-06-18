<?php

namespace App\Controllers\EntrepreneurshipChallenge;

use App\Controllers\AccessControls\PublicAccess;
use App\Models\EntrepreneurshipChallenge\CUD;
use App\ResponseCodes;
use Core\View;
use Exception;
use Library\Tools\Debug;


class Index extends \Core\Controller {

    use PublicAccess;

    /**
     * @throws Exception
     */

    public function indexAction()
    {
        View::renderTemplate('pages/entrepreneurship-challenge/index.twig');
    }
    public function thankYouFinalAction()
    {
        View::renderTemplate('pages/entrepreneurship-challenge/thank-you-final.twig');
    }
    public function thankYouForRegistrationAction()
    {
        View::renderTemplate('pages/entrepreneurship-challenge/thank-you-registration.twig');
    }
    public function createAction()
    {
        /*$_POST = json_decode(file_get_contents('php://input'),true);*/
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->insert($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$result);
    }

    /*public function uploadAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => 'required-json'
        ];
        $this->filesRequest = [
            'group_photo' => '',
            'participant_1_college_id' => '',
            'participant_2_college_id' => '',
            'participant_3_college_id' => '',
            'participant_4_college_id' => '',
            'participant_5_college_id' => '',
            'business_plan' => '',
        ];
        $this->validateRequest();
        $data = (new CUD())->uploadParticipantsIds($this->post['data'], $this->files);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }*/

    /**
     * @throws Exception
     */
    public function updateAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => 'required',
            'data' => 'required-json'
        ];
        $this->filesRequest = [
            'group_photo' => '',
            'participant_1_college_id' => 'required',
            'participant_2_college_id' => 'required',
            'participant_3_college_id' => 'required',
            'participant_4_college_id' => 'required',
            'participant_5_college_id' => 'required',
            'participant_6_college_id' => '',
            'participant_7_college_id' => '',
            'participant_8_college_id' => '',
            'business_plan' => 'required',
        ];
        $this->validateRequest();
        $data = (new CUD())->updateData( $this->post['id'],$this->post['data'], $this->files);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }
}