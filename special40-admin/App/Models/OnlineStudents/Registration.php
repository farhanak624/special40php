<?php

namespace App\Models\OnlineStudents;

use App\Models\Authentication\Authentication;
use App\Models\Authentication\CUD;
use App\Models\Authentication\View;
use App\ResponseCodes;
use Exception;

class Registration
{
    public function startRegistration(string $data): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $authId = (new View())->getOneByCondition(['email' => $data['email']]);
        if(!empty($authId)){
            $status = $authId['status'];
            if($status != Config::$status['non-registered']){
                throw new Exception(ResponseCodes::$userExists['msg'], ResponseCodes::$userExists['code']);
            }
        }else{
            $authCreateData= [
                'name' => $data['name'],
                'email' => $data['email'],
                'user_type' => 'student',
            ];
            (new CUD())->create($authCreateData);
        }
        (new Authentication())->sendEmailOTPForRegistration($data['email']);
        return true;
    }

    /**
     * @throws Exception
     */
    public function completeRegistration(string $data): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $otp = $data['otp'];
        $contactNumber = $data['contact_number'];
        $email = $data['email'];
        $section = $data['section'] ?? 'student';
        $userData = (new View())->getOneByCondition(['email' => $email]);
        if(empty($userData)){
            throw new Exception(ResponseCodes::$userNotExist['msg'], ResponseCodes::$userNotExist['code']);
        }
        $authCUD = new CUD();
        $authentication = new Authentication();
        $authentication->checkOTP('email', $email, $otp);
        $updateData = [
            'contact_number' => $contactNumber,
        ];
        $result =  $authCUD->update((string)$userData['_id'], $updateData, 'registration');
        $authCUD->changeStatus((string)$userData['_id'], json_encode([
            'status' => 'active'
        ]),'Registration');
        $createData = [
            'auth_id' => (string)$userData['_id'],
            'email' => $email,
            'name' => $userData['name'],
            'contact_number' => $contactNumber,
        ];
        $classMap = [
            'entrepreneurship_challenge' => new \App\Models\EntrepreneurshipChallenge\CUD()
        ];
        if($section != 'student' && !isset($classMap[$section])){
            throw new Exception('Please set class for this section at Students Registration Section', ResponseCodes::$internalError['code']);
        }
        $classMap[$section]->create($createData);
        $authentication->autoLogin('email', $email);
        return $result;
    }
}