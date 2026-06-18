<?php

namespace App\Models\Customers;

use App\Models\Customers\Config;
use App\Models\Customers\View;
use App\Models\Authentication\Authentication;
use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;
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
                'user_type' => 'customer',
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
        $collegeName = $data['college_name'];
        $email = $data['email'];
        $userData = (new View())->getOneByCondition(['email' => $email]);
        if(empty($userData)){
            throw new Exception(ResponseCodes::$userNotExist['msg'], ResponseCodes::$userNotExist['code']);
        }
        (new Authentication())->checkOTP('email', $email, $otp);
        $updateData = [
            /*'country_code' => $countryCode,*/
            'contact_number' => $contactNumber,
            'college_name' => $collegeName,
        ];
        $result =  parent::update((string)$userData['_id'], $updateData, 'registration');
        (new \App\Models\Customers\CUD())->changeStatus((string)$userData['_id'], [
            'status' => 'active'
        ],'Registration');
        $authDetails = (new \App\Models\Authentication\View())->getOneByCondition(['email' => $email]);
        (new \App\Models\Authentication\CUD())->changeStatus((string)$authDetails['_id'], [
            'status' => 'active'
        ] );
        (new Authentication())->autoLogin('email', $email);
        return $result;
    }


}