<?php

namespace App\Models\Students;

use App\Models\Students\Config;
use App\ResponseCodes;
use Exception;

class View extends \Library\Base\MongoDB\View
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
        $data = parent::getOneByCondition([
            'auth_id' => $id,
        ]);
        if(empty($data)){
            throw new Exception( 'Student not found',ResponseCodes::$validationError['code']);
        }
        return [
            'id' => (string)$data['_id'],
            'name' => $data['name'] ?? '',
            'email' => $data['email'],
            'mobile' => $data['contact_number'] ?? '',
            'auth_id' => $data['auth_id'] ?? '',
        ];
    }
    public function getUserDetailsByEmail(string $email): object|array|null
    {
        return parent::getOneByField('email', $email);
    }

}