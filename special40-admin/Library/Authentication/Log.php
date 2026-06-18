<?php

namespace Library\Authentication;

use App\Models\Authentication\Config;
use Exception;
use Library\Tools\JWTWrapper;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;

class Log
{
    /**
     * Inserts a log entry into the authentication log collection.
     *
     * @param string $type
     * @param string $userType
     * @param array $userData
     * @throws Exception
     */
    public function insert(string $type, string $userType, array $userData = []): void
    {
        if (JWTWrapper::checkUserLoginStatus(Config::getJWTTokenCookieName($userType)) && empty($userData)) {
            $userData = JWTWrapper::getPayload(Config::getJWTTokenCookieName($userType));
        }

        $userId = $userData['id'] ?? '';
        $userData = $this->filterUserData($userData);

        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection(\App\Models\Authentication\Config::$authLogCollectionName);
        $collection->insertOne([
            'ip' => $_SERVER['REMOTE_ADDR'],
            'user_agent' => $_SERVER['HTTP_USER_AGENT'],
            'user_data' => $userData,
            'user_id' => $userId,
            'created_at' => MongoWrapper::getMongoDateTime(),
            'type' => $type
        ]);
    }

    /**
     * Filters out unnecessary data from the user data array.
     *
     * @param array $userData
     * @return array
     */
    private function filterUserData(array $userData): array
    {
        $dataToRemove = ['avatar', 'iat', 'exp', 'first_login'];
        foreach ($dataToRemove as $key) {
            if (isset($userData[$key])) {
                unset($userData[$key]);
            }
        }
        return $userData;
    }
}