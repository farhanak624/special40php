<?php

namespace App\Controllers\OfflineStudents;

use App\Controllers\AccessControls;
use App\Models\OfflineStudents\CUD;
use App\ResponseCodes;
use Core\View;



class Index extends \Core\Controller
{

    use AccessControls\PublicAccess;



    public function profileAction()
    {
        $this->getRequest = [
            'student_id' => 'required',
            'batch_id' => 'required'
        ];

        $this->validateRequest();

        $user = (new \App\Models\Students\View())->getByID($this->get['student_id']);

        View::renderTemplate('pages/offline-students/profile.twig', [
            'user' => $user,
            'student_id' => $this->get['student_id']
        ]);
    }
    public function profileUploadAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => 'required',
            'data' => 'required-json'
        ];
        $this->filesRequest = [
            'aadhaar' => 'required',
            'sslc' => 'required',
            'plus_two' => 'required',
            'graduation' => 'required',
            'photo' => 'required',
        ];
        $this->validateRequest();
        $data = (new CUD())->uploadCertificateData($this->post['id'], $this->post['data'], $this->files);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }




}

