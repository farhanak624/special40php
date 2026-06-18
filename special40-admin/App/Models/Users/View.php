<?php

namespace App\Models\Users;

use App\Models\Common\MongoWrapper;
use App\Models\Users\Config as UserConfig;
use App\ResponseCodes;
use Exception;
use Library\Cache\Local;

;

class View extends \Library\Base\MongoDB\View
{

    public function __construct()
    {
        $this->config = new UserConfig();
    }


    public function getUserDetailsByEmail(string $email): object|array|null
    {
        return parent::getOneByField('email', $email);
    }


    /**
     * @throws \Exception
     */
    public function getUsersWithAvatarsGroupedByDepartment($status = "all", $department = "all"): array
    {

        $returnData = [];
        $data = $this->getUsersListGroupedById($status, $department);
        foreach ($data as $id => $userData) {
            $returnData[$userData['department']][$id] = [
                'name' => $userData['name'],
                'avatar' => $userData['avatar'],
                'id' => $userData['_id'],
                'department' => $userData['department'],
                'status' => $userData['status'],
                'statusText' => $userData['statusText'],
                'designation' => $userData['designation'] ?? '',
            ];
        }
        return $returnData;
    }

    /**
     * @throws \Exception
     */
    public function getUsersListGroupedById($status = "all", $department = "all"): array
    {
        $condition = [];
        if ($status != "all") {
            $condition = [
                'status' => UserConfig::$status[$status]
            ];
        }
        if ($department != "all") {
            $condition = [
                'department' => $department
            ];
        }
        $data = parent::getAll(filter: json_encode($condition),limit:"all", projection: [
            'designation' => 1,
            'department' => 1,
            'name' => 1,
            'avatar' => 1,
            '_id' => 1,
            'id' => 1,
            'status' => 1,
            'rate' => 1,
            'email' => 1
        ]);
        $data = $data['data'];
        $returnData = [];
        $statusTextArray = array_flip(UserConfig::$status);
        foreach ($data as $user) {
            $returnData[(string)$user['_id']] = [
                'name' => $user['name'],
                'avatar' => $user['avatar'],
                'id' => (string)$user['_id'],
                'department' => $user['department'],
                'status' => $user['status'],
                'statusText' => $statusTextArray[$user['status']],
                'rate' => $user['rate'] ?? 0,
                'designation' => $user['designation'] ?? '',
                'email' => $user['email'],
            ];
        }
        return $returnData;
    }


    /**
     * @throws Exception
     */
    public function getCachedUserList(): array
    {
        $userListCache = (new Local())->get('user_list');
        if(empty($userListCache)) {
            $userList = $this->getUsersListGroupedById();
            (new Local())->add('user_list', $userList);
        } else {
            $userList = $userListCache;
        }
        return $userList;
    }


    public function getUsersByIds(array $idList): array
    {
        return parent::getByCondition(condition: [
            '_id' => [
                '$in' => $idList
            ]
        ]);
    }

    public function checkUserNameExists(mixed $username): bool
    {
        $data = parent::getOneByField('username', $username);
        if (empty($data)) {
            return false;
        }
        return true;
    }

    public function getDetailsForToken(string $id): array
    {
        $data = parent::getByID($id);
        if(empty($data)){
            throw new Exception( 'User not found',ResponseCodes::$validationError['code']);
        }
        return [
            'id' => (string)$data['_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'department' => $data['department'],
            'privileges' => $data['privileges'],
            'designation' => $data['designation'],
            'avatar' => $data['avatar'] ?? "",
        ];
    }

    public function getCountsByStatus(): array
    {
        $pipeline = [
            [
                '$group' => [
                    '_id' => '$status',
                    'count' => [
                        '$sum' => 1
                    ]
                ]
            ]
        ];
        $data = parent::aggregate($pipeline);
        $result = [];
        $statusArray = array_flip(Config::$status);
        $total = 0;
        foreach ($data as $item) {
            $status = $statusArray[$item['_id']];
            $result[$status] = $item['count'];
            $total += $item['count'];
        }
        $result['total'] = $total;
        foreach (Config::$status as $key => $value) {
            if (!isset($result[$key])) {
                $result[$key] = 0;
            }
        }
        return $result;
    }




}