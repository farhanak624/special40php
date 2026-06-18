<?php

namespace App\Models\Students;

use App\Models\Students\Config;
use App\Models\Students\View;
use App\Models\Authentication\Authentication;
use App\ResponseCodes;
use Exception;
use Library\Storage\LinodeObjectStorage;
use Library\Tools\Debug;
use Library\Tools\ImageCompressor;
use Library\Tools\JWTWrapper;
use Random\RandomException;
use Throwable;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * Register a new user, and send an OTP to the user's email, and add user to authentication collection
     * @param string $data
     * @return bool
     * @throws RandomException
     * @throws Throwable
     */
    public function startRegistration(string $data): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $createData = [
            'name' => $data['name'],
            'email' => $data['email'],
        ];
        $userData = (new View())->getOneByCondition(['email' => $data['email']]);
        if(!empty($userData)){
           $status = $userData['status'];
           if($status != Config::$status['non-registered']){
               throw new Exception(ResponseCodes::$userExists['msg'], ResponseCodes::$userExists['code']);
           }
           $id = (string)$userData['_id'];
        }else{
            $id = parent::create($createData);
            $authCreateData= [
                'user_id' => $id,
                'email' => $data['email'],
                'user_type' => 'student',
            ];
            (new \App\Models\Authentication\CUD())->create($authCreateData);
        }
        (new Authentication())->sendEmailOTPForRegistration($data['email']);
        return true;
    }

    /**
     * @throws Exception
     */
    public function completeRegsitration(mixed $data)
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $otp = $data['otp'];
        /*$countryCode = $data['country_code'];*/
        $contactNumber = $data['contact_number'];
        $email = $data['email'];
        $userData = (new View())->getOneByCondition(['email' => $email]);
        if(empty($userData)){
            throw new Exception(ResponseCodes::$userNotExist['msg'], ResponseCodes::$userNotExist['code']);
        }
        (new Authentication())->checkOTP('email', $email, $otp);
        $updateData = [
            /*'country_code' => $countryCode,*/
            'contact_number' => $contactNumber,
        ];
        $result =  parent::update((string)$userData['_id'], $updateData, 'registration');
        (new CUD())->changeStatus((string)$userData['_id'], [
            'status' => 'active'
        ],'Registration');
        $authDetails = (new \App\Models\Authentication\View())->getOneByCondition(['email' => $email]);
        (new \App\Models\Authentication\CUD())->changeStatus((string)$authDetails['_id'], [
            'status' => 'active'
        ] );
        (new Authentication())->autoLogin('email', $email);
        return $result;
    }

    public function uploadCertificateData(string $id, string $data, array $files): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        if($files['photo']){
            (new ImageCompressor)->compress($files['photo'],[
                'quality' => 75,
                'maxWidth' => 500,
                'maxHeight' => 500,
                'ratio' => 'auto',
                'convertToJpg' => true
            ]);
        }
        foreach ($files as $fileName => $file) {
            $filePath = $file['tmp_name'];
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $key = 'special-forty/online-classes/certificates/' . $id . '/' . $fileName.".".$extension;
            $result = (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $filePath);
            $data['certificate_details'][$fileName] = $result['ObjectURL'];
        }
        $result = parent::update($id, $data, createLog: false);
        return $result;
    }

    public function reUploadCertificateData(string $id, string $data, array $files): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $existing = (new \App\Models\Students\View())->getByID($id);
        if (!$existing) {
            return false;
        }

        $certificateDetails = $existing['certificate_details'] ?? [];
        if (!empty($data['certificate_details'])) {
            $certificateDetails = array_merge($certificateDetails, $data['certificate_details']);
        }
        if (!empty($files)) {
            foreach ($files as $fileName => $file) {
                if (!empty($file['tmp_name'])) {
                    if ($fileName === 'photo') {
                        (new ImageCompressor)->compress($file, [
                            'quality' => 75,
                            'maxWidth' => 500,
                            'maxHeight' => 500,
                            'ratio' => 'auto',
                            'convertToJpg' => true
                        ]);
                    }
                    $filePath = $file['tmp_name'];
                    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
                    $key = 'special-forty/online-classes/certificates/' . $id . '/' . $fileName . "." . $extension;

                    $result = (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $filePath);
                    $certificateDetails[$fileName] = $result['ObjectURL'];
                }
            }
        }
        $updateData = ['certificate_details' => $certificateDetails];
        return parent::update($id, $updateData, createLog: false);
    }

}