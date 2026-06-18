<?php

namespace App\Models\Authentication;


use App\Models\Authentication\Authentication;
use App\Models\Authentication\Config;
use App\Models\Authentication\CUD;
use App\Models\Authentication\View;
use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;
use Throwable;

class Registration
{
    private static array $classMap;

    public function __construct()
    {
        self::$classMap = [
            'entrepreneurship_challenge' => new \App\Models\EntrepreneurshipChallenge\CUD(),
            'student' => new \App\Models\Students\CUD(),
        ];
    }

    /**
     * @throws Throwable
     */
    public function startRegistration(string $data): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $data['email'] = strtolower($data['email']);
        $authData = (new View())->getOneByCondition(['email' => $data['email']]);

        if (!empty($authData)) {
            $status = $authData['status'];
            $userType = $authData['user_type'];
            if($userType != 'student'){
                $type = $userType;
                if($userType == 'user'){
                    $type = "Staff";
                }
                throw new Exception("This is email is already registered, as a different user type: {$type}", ResponseCodes::$userExists['code']);
            }
            if ($status != Config::$status['non-registered']) {
                throw new Exception(ResponseCodes::$userExists['msg'], ResponseCodes::$userExists['code']);
            }
        } else {
            $authCreateData = [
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
        $data['email'] = strtolower($data['email']);
        $otp = $data['otp'];
        $contactNumber = $data['contact_number'];
        $email = $data['email'];
        $section = $data['section'] ?? 'student';

        $userData = (new \App\Models\Authentication\View())->getOneByCondition(['email' => $email]);
        if (empty($userData)) {
            throw new Exception(ResponseCodes::$userNotExist['msg'], ResponseCodes::$userNotExist['code']);
        }
        $authCUD = new CUD();
        $authentication = new Authentication();
        $authentication->checkOTP('email', $email, $otp);
        $updateData = [
            'contact_number' => $contactNumber,
        ];
        $result = $authCUD->update((string)$userData['_id'], $updateData, 'registration');
        $authCUD->changeStatus((string)$userData['_id'], json_encode([
            'status' => 'active'
        ]));
        $createData = [
            'auth_id' => (string)$userData['_id'],
            'email' => $email,
            'name' => $userData['name'],
            'contact_number' => $contactNumber,
        ];
        if (!isset(self::$classMap[$section])) {
            throw new Exception('Please set class for this section at Registration Section in Authentication Modal', ResponseCodes::$internalError['code']);
        }

        $id = self::$classMap[$section]->create($createData);
        self::$classMap[$section]->changeStatus((string)$id, json_encode([
            'status' => 'active'
        ]));

        $authentication->autoLogin('email', $email);
        return $result;
    }
}