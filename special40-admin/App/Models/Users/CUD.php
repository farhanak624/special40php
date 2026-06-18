<?php

namespace App\Models\Users;

use App\Models\Authentication;
use App\Models\Users\Config as UserConfig;
use Exception;
use Library\Base\MongoDB\Logger;
use Library\Cache\Local;
use Library\Databases\MongoDB\Wrapper;
use Library\Storage\LocalFileUploader;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new UserConfig();
    }

    /**
     * @throws Exception
     */
    public function upload(string $data, $image): string
    {
        $dataArray = json_decode(htmlspecialchars_decode($data),true)['data'];
        $dataArray['avatar'] = "";
        if($image != ""){
            $dataArray['avatar'] = $this->uploadAvatar($image);
        }
        /*$dataArray['avatar'] = $this->uploadAvatar($image);*/
        $email = $dataArray['email'];
        $userId =  parent::create(json_encode($dataArray));
        (new Authentication\CUD())->create([
            'email' => $email,
            'password' => $email,
            'user_id' => (string)$userId,
            'user_type' => 'user'
        ]);
        (new Local())->update('user_list', (new View())->getUsersListGroupedById());
        return $userId;
    }

    /**
     * @throws Exception
     */
    public function changePassword(string $password, string $oldPassword): bool
    {
        (new Authentication\CUD())->changePassword($password, $oldPassword);
        return true;
    }

    private function uploadAvatar($avatar): string
    {
        /*Configuration::instance(Config::getCloudinaryConfig());
        return (new UploadApi())->upload($avatar['tmp_name'], [
                'folder' => 'user/avatar',
                "format" => "jpg",
            ]
        )['secure_url'];*/
        return (new LocalFileUploader())->uploadFile(file: $avatar, fileName: "", path: "user_profile_icons/", fileTypes: ['image']);
    }

    /**
     * @throws ApiError
     * @throws Exception
     */
    public function changeAvatar($avatar): string
    {
        $url = $this->uploadAvatar($avatar);
        $userID = (new JWTWrapper())->getPayload()['id'];
        parent::update($userID, ['avatar' => $url], "change avatar");
        (new Local())->update('user_list', (new View())->getUsersListGroupedById());
        return $url;
    }

    /**
     * @throws Exception
     */
    public function updateUser(string $id, string $data, $avatar)
    {
        $userData = json_decode(json: html_entity_decode($data), associative: true);
        if (isset($avatar['image'])) {
            $userData['avatar'] = $this->uploadAvatar($avatar['image']);
        }
        $data =  parent::update($id, $userData, "update");
        (new Local())->update('user_list', (new View())->getUsersListGroupedById());
        return $data;
    }

    /**
     * @throws Exception
     */
    public function assignManager(string $id, string $data): bool
    {
        $user = 'system';
        if ((new JWTWrapper())->checkUserLoginStatus()) {
            $user = (new JWTWrapper())->getPayload()['id'];
        }
        $mongo = new Wrapper();
        $collection = $mongo->getCollection(collectionName: $this->config::$collectionName);
        $data = json_decode(htmlspecialchars_decode($data), $data);
        $managerID = $data['manager'] ;
        $designation = $data['designation'];
        $handler = (new View())->getByID($managerID)['name'] ?? "";
        $collection->updateOne(['_id' => new ObjectId($id)],
            [
                '$set' => [$designation => $managerID],
            ]
        );
        (new Logger())->insert(section: $this->config::$sectionName, sectionID: $id, type: 'user_assigned', title: "$handler assigned as $designation", logData: $data['note'] ?? "", user: $user);
        return true;
    }


}