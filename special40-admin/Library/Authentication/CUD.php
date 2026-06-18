<?php

namespace Library\Authentication;

use App\Models\Authentication\Config;
use Library\Tools\JWTWrapper;
use App\ResponseCodes;
use Exception;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new \App\Models\Authentication\Config();
    }

    /**
     * Creates a new user with hashed password.
     *
     * @param array|string $data
     * @return string
     * @throws Exception
     */
    public function create(array|string $data): string
    {
        $userType = $data['user_type'];
        if (!in_array($userType, Config::$availableUserTypes)) {
            throw new Exception('Invalid user type', ResponseCodes::$validationError['code']);
        }
        $user = (new View())->getOneByCondition(['email' => $data['email']]);
        $password = $data['password'] ?? $data['email'];
        $data['password'] = Authentication::createPasswordHash($password);
        if(!empty($user)){
            if($user['status'] != \App\Models\Authentication\Config::$status['active']){
                throw new Exception(ResponseCodes::$userExists['msg'], ResponseCodes::$userExists['code']);
            }
            return (string)$user['_id'];
        }else{
            return parent::create($data);
        }

    }

    /**
     * Sets a new password for the user.
     *
     * @param string $loginField
     * @param string $loginValue
     * @param string $password
     * @return bool
     * @throws Exception
     */
    public function setPassword(string $loginField, string $loginValue, string $password): bool
    {
        Authentication::checkPasswordQuality($password);
        $id = (new View())->getOneByCondition([$loginField => $loginValue], ['_id'])['_id'];
        $hashedPassword = Authentication::createPasswordHash($password);
        return parent::update($id, ['password' => $hashedPassword], 'password reset');
    }

    /**
     * Changes the status of the user.
     *
     * @param string $id
     * @param string $status
     * @param string $userType
     * @return bool
     * @throws Exception
     */
    public function changeUserStatus(string $id, string $status, string $userType = ""): bool
    {
        $statusCode = \App\Models\Authentication\Config::$status[$status];
        parent::updateByCondition(['id' => $id, 'user_type' => $userType], ['status' => $statusCode], 'status changed');
        return true;
    }

    /**
     * Changes the password for the user after verifying the old password.
     *
     * @param string $password
     * @param string $oldPassword
     * @return bool
     * @throws Exception
     */
    public function changePassword(string $password, string $oldPassword): bool
    {
        Authentication::checkPasswordQuality($password);
        $email = (new JWTWrapper())->getPayload()['email'];
        (new Authentication())->login($email, $oldPassword);
        $condition = ['email' => $email];
        $hashedPassword = Authentication::createPasswordHash($password);
        parent::updateByCondition($condition, ['password' => $hashedPassword], 'password changed');
        (new Authentication())->logout();
        return true;
    }
}