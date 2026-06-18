<?php

namespace App\Models\Customers;

use App\Models\Customers\Config;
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
        $data = parent::getByID($id);
        if(empty($data)){
            throw new Exception( 'Customer not found',ResponseCodes::$validationError['code']);
        }
        return [
            'id' => (string)$data['_id'],
            'name' => $data['name'] ?? '',
            'email' => $data['email'],
            'business_name' => $data['business_name'] ?? '',
            'business_phone' => $data['business_phone'] ?? '',
        ];
    }
    public function getUserDetailsByEmail(string $email): object|array|null
    {
        return parent::getOneByField('email', $email);
    }

}