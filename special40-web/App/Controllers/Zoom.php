<?php

namespace App\Controllers;

use App\Controllers\AccessControls\PublicAccess;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;
use Library\Zoom\Meeting\Meeting;
use Library\Zoom\Meeting\MeetingEmbedSDK;
use Library\Zoom\Meeting\Registrants;

class Zoom extends Controller
{

    use PublicAccess;

    public function createMeetingAction()
    {
        $data = (new Meeting())->createMeeting();
        /*$meetingId = $data['id'];*/

        /*Debug::dumpAndDie($data);*/
    }

    public function addRegistrantsAction()
    {
        (new Registrants())->createRegistrants('87569760090');
    }





}