<?php

namespace App\Models\Authentication;

use App\Models\Authentication\Config;
use Exception;

class View extends \Library\Authentication\View
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws Exception
     */
    public function getDetailsForToken(string $id): array
    {
        $userData = parent::getByID($id);
        if (empty($userData)) {
            return [];
        }
        return [
            'id' => $userData['_id'],
            'name' => $userData['name'],
            'email' => $userData['email'],
            'user_type' => $userData['user_type'],
            'auth_id' => $userData['auth_id'] ?? "",
            'contact_number' => $userData['contact_number']
        ];
    }

}