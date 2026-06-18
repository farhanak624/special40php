<?php

namespace Library\Authentication;

use App\Configs\Project;
use App\Models\Authentication\Config;
use Library\Notification\Email;
use Library\Notification\SMS;
use Library\Tools\JWTWrapper;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;
use App\ResponseCodes;
use Exception;
use Random\RandomException;
use Throwable;

class Authentication
{
    /**
     * Logs out the user by clearing the JWT token cookie.
     *
     * @param string $userType
     * @throws Exception
     */
    public function logout(string $userType = "user"): void
    {
        if (Config::$logAuthentication) {
            (new Log())->insert(type: 'logout', userType: $userType);
        }
        $cookieName = Config::getJWTTokenCookieName($userType);
        unset($_COOKIE[$cookieName]);
        setcookie($cookieName, '', time() - 3600, '/');
        setcookie($cookieName, '', time() - 3600, '/', $_SERVER['SERVER_NAME'], false, true);
    }

    /**
     * Creates a JWT token for the user and sets it as a cookie.
     *
     * @param string $id
     * @param string $userType
     * @return array
     * @throws Exception
     */
    private function createUserToken(string $id, string $userType): array
    {
        if (!in_array($userType, Config::$availableUserTypes)) {
            throw new Exception('Invalid user type', ResponseCodes::$validationError['code']);
        }
        $userDetailsClass = Config::getUserDetailsModel($userType);
        $details = $userDetailsClass->getDetailsForToken($id);
        $token = (new JWTWrapper())->generateToken(userDetailsArray: $details);
        $expiryPeriod = time() + 60 * 60 * 24 * Config::$userTokenExpiryInDays;
        setcookie(Config::getJWTTokenCookieName($userType), $token, $expiryPeriod, '/', secure: true, httponly: true);
        return $details;
    }

    /**
     * Logs in the user by verifying credentials and creating a JWT token.
     *
     * @param string $loginValue
     * @param string $password
     * @return bool
     * @throws Exception
     */
    public function login(string $loginValue, string $password): bool
    {
        $condition = $this->buildLoginCondition($loginValue);
        $condition['status'] = \App\Models\Authentication\Config::$status['active'];
        $user = (new \App\Models\Authentication\View())->getOneByCondition($condition);
        if (empty($user) || !$this->verifyPassword($user['password'], $password)) {
            throw new Exception("Invalid credentials", ResponseCodes::$loginFailure['code']);
        }
        $userData = $this->createUserToken((string)$user['_id'], $user['user_type']);
        if (Config::$logAuthentication) {
            (new Log())->insert(type: 'login', userType: $user['user_type'], userData: $userData);
        }
        return true;
    }

    /**
     * Builds the login condition based on available login fields.
     *
     * @param string $loginValue
     * @return array
     */
    private function buildLoginCondition(string $loginValue): array
    {
        $availableLoginFields = Config::$availableLoginFields;
        $condition = [];
        if (count($availableLoginFields) > 1) {
            $orCondition = $orCondition = array_map(
                fn($field) => [$field => $field === 'email' ? strtolower($loginValue) : $loginValue],
                $availableLoginFields
            );
            $condition['$or'] = $orCondition;
        } else {
            $condition[$availableLoginFields[0]] = $loginValue;
        }
        return $condition;
    }

    /**
     * Sends an OTP to the user's mobile for login.
     *
     * @param string $mobile
     * @return bool
     * @throws RandomException
     * @throws Exception
     */
    public function sendMobileOTPForLogin(string $mobile): bool
    {
        $this->checkUserExists('mobile', $mobile);
        $otp = $this->generateAndSaveOTP(['mobile' => $mobile]);
        SMS::notify($mobile, Config::getSMSData()['login_otp_message'], $otp);
        return true;
    }

    /**
     * Sends an OTP to the user's email for login.
     *
     * @param string $email
     * @return bool
     * @throws Exception
     * @throws Throwable
     */
    public function sendEmailOTPForLogin(string $email): bool
    {
        $email = strtolower($email);
        $user = (new \App\Models\Authentication\View())->getOneByCondition(['email' => $email, 'status' => \App\Models\Authentication\Config::$status['active']]);
        if (empty($user)) {
            throw new Exception(message: ResponseCodes::$userNotExist['msg'], code: ResponseCodes::$userNotExist['code']);
        }
        $otp = $this->generateAndSaveOTP(['email' => $email]);
        /* sometimes email otp need to be rerouted to admin email for doing things for students */
       /* $rerouteEmails = [ "noyalkcheriyan1273@gmail.com","nihalmohammed463@gmail.com" ];
           if (in_array(needle: $email, haystack: $rerouteEmails)) {
               $email = 'nayanamarkspot@gmail.com';
           }*/
           Email::notify($email, 'Verification OTP - ' . Project::$appName, [
               'template' => 'email/email-verify-otp.twig',
               'data' => ['otp' => $otp]
           ]);
           return true;
       }

       /**
        * Logs in the user with OTP.
        *
        * @param string $loginField
        * @param string $loginValue
        * @param int $otp
        * @return bool
        * @throws Exception
        */
    public function loginWithOTP(string $loginField, string $loginValue, int $otp): bool
    {
        if ($loginField == "email") {
            $loginValue = strtolower($loginValue);
        }
        $user = (new View())->getOneByCondition([$loginField => $loginValue, 'status' => \App\Models\Authentication\Config::$status['active']]);
        if ($otp != $user['otp']) {
            throw new Exception(message: ResponseCodes::$validationError['msg'], code: ResponseCodes::$validationError['code']);
        }
        $userData = $this->createUserToken((string)$user['_id'], $user['user_type']);
        if (Config::$logAuthentication) {
            (new Log())->insert(type: 'login', userType: $user['user_type'], userData: $userData);
        }
        return true;
    }

    /**
     * Auto login an user.
     *
     * @param string $loginField
     * @param string $loginValue
     * @param int $otp
     * @return bool
     * @throws Exception
     */
    public function autoLogin(string $loginField, string $loginValue): bool
    {
        if ($loginField == "email") {
            $loginValue = strtolower($loginValue);
        }
        $user = (new View())->getOneByCondition([$loginField => $loginValue]);
        $userData = $this->createUserToken((string)$user['_id'], $user['user_type']);
        if (Config::$logAuthentication) {
            (new Log())->insert(type: 'login', userType: $user['user_type'], userData: $userData);
        }
        return true;
    }

    /**
     * Checks the quality of the password.
     *
     * @param string $password
     * @throws Exception
     */
    public static function checkPasswordQuality(string $password): void
    {
        if (strlen($password) < Config::$passWordLength) {
            throw new Exception('Password must be at least 8 characters long', ResponseCodes::$validationError['code']);
        }
        $passwordStrength = Config::$passwordStrength;
        if ($passwordStrength['lowercase'] && !preg_match('/[a-z]/', $password)) {
            throw new Exception('Password must contain at least one lowercase character', ResponseCodes::$validationError['code']);
        }
        if ($passwordStrength['uppercase'] && !preg_match('/[A-Z]/', $password)) {
            throw new Exception('Password must contain at least one uppercase character', ResponseCodes::$validationError['code']);
        }
        if ($passwordStrength['number'] && !preg_match('/[0-9]/', $password)) {
            throw new Exception('Password must contain at least one number', ResponseCodes::$validationError['code']);
        }
        if ($passwordStrength['special'] && !preg_match('/[!@#$%^&*()\-_=+{};:,<.>]/', $password)) {
            throw new Exception('Password must contain at least one special character', ResponseCodes::$validationError['code']);
        }
    }

    /**
     * Sends an OTP to the user's email for forgot password.
     *
     * @param string $email
     * @return bool
     * @throws Exception
     * @throws Throwable
     */
    public function sendEmailOTPForRegistration(string $email): bool
    {
        $email = strtolower($email);
        /*$check = $this->checkUserExists('email', $email, 'non-registered', false);
        if($check){
            throw new Exception(ResponseCodes::$userExists['msg'], ResponseCodes::$userExists['code']);
        }*/
        $otp = $this->generateAndSaveOTP(['email' => $email]);
     /*   if (in_array(strtolower($email), [
    'junu22802@gmail.com',
    'alwinantony3365@gmail.com',
    'hibashereen064@gmail.com',
    'nihalsofia461@gmail.com',
    'swathy1996official@gmail.com',
    'bijooshpadmakumar522@gmail.com',
    'jeenasebin95@gmail.com',
    'kkmuhammed268@gmail.com',
])) {
    $email = 'nayanamarkspot@gmail.com';
}*/
        Email::notify($email, 'Verification OTP - ' . Project::$appName, [
            'template' => 'email/email-verify-otp.twig',
            'data' => ['otp' => $otp]
        ]);
        return true;
    }

    /**
     * Sends an OTP to the user's email for forgot password.
     *
     * @param string $email
     * @return bool
     * @throws Exception
     * @throws Throwable
     */
    public function sendEmailOTPForForgotPassword(string $email): bool
    {
        $email = strtolower($email);
        $this->checkUserExists('email', $email);
        $otp = $this->generateAndSaveOTP(['email' => $email]);
        Email::notify($email, 'Verification OTP - ' . Project::$appName, [
            'template' => 'email/email-verify-otp.twig',
            'data' => ['otp' => $otp]
        ]);
        return true;
    }

    /**
     * Sends an OTP to the user's mobile for forgot password.
     *
     * @param string $email
     * @return bool
     * @throws Exception
     * @throws Throwable
     */
    public function sendMobileOTPForForgotPassword(string $email): bool
    {
        $email = strtolower($email);
        $this->checkUserExists('email', $email);
        $otp = $this->generateAndSaveOTP(['email' => $email]);
        SMS::notify($email, Config::getSMSData()['reset_password_otp_message'], $otp);
        return true;
    }

    /**
     * Checks the OTP for the user.
     *
     * @param string $loginField
     * @param string $loginValue
     * @param int $otp
     * @param string $userType
     * @return bool
     * @throws Exception
     */
    public function checkOTP(string $loginField, string $loginValue, int $otp, string $userType = ""): bool
    {
        if ($loginField == "email") {
            $loginValue = strtolower($loginValue);
        }
        $user = (new View())->getOneByCondition([$loginField => $loginValue]);
        if ($otp != $user['otp']) {
            throw new Exception(message: 'Invalid OTP, try again', code: ResponseCodes::$validationError['code']);
        }
        return (new CUD())->updateByCondition([$loginField => $loginValue], ['otp' => ''], 'OTP verified');
    }

    /**
     * Resets the password for the user after verifying the OTP.
     *
     * @param string $loginField
     * @param string $loginValue
     * @param int $otp
     * @param string $password
     * @return bool
     * @throws Exception
     */
    public function forgotPasswordResetPassword(string $loginField, string $loginValue, int $otp, string $password): bool
    {
        if ($loginField == "email") {
            $loginValue = strtolower($loginValue);
        }
        static::checkPasswordQuality($password);
        $this->checkOTP($loginField, $loginValue, $otp);
        (new CUD())->setPassword($loginField, $loginValue, $password);
        return true;
    }

    /**
     * Verifies the password against the hash.
     *
     * @param string $passwordHash
     * @param string $password
     * @return bool
     */
    private static function verifyPassword(string $passwordHash, string $password): bool
    {
        return password_verify($password, $passwordHash);
    }

    /**
     * Creates a password hash.
     *
     * @param string $password
     * @return string
     */
    public static function createPasswordHash(string $password): string
    {
        return password_hash($password, PASSWORD_DEFAULT);
    }

    /**
     * Checks if the user exists based on the field and value.
     *
     * @param string $field
     * @param string $value
     * @throws Exception
     */
    private function checkUserExists(string $field, string $value, $status = "active", bool $throwError = true): bool
    {
        if ($field == "email") {
            $value = strtolower($value);
        }
        $check = (new View())->checkUserExists($field, $value, $status);
        if (!$check && $throwError) {
            throw new Exception(message: ResponseCodes::$userNotExist['msg'], code: ResponseCodes::$userNotExist['code']);
        }
        return $check;
    }

    /**
     * Generates an OTP and saves it to the database.
     *
     * @param array $condition
     * @return int
     * @throws RandomException
     * @throws Exception
     */
    private function generateAndSaveOTP(array $condition): int
    {
        $otp = random_int(100000, 999999);
        (new CUD())->updateByCondition($condition, ['otp' => $otp], 'OTP generated', createLog: false);
        return $otp;
    }


}