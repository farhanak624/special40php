<?php

namespace Library\Authentication;

use App\ResponseCodes;
use Exception;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new \App\Models\Authentication\Config();
    }


    /**
     * @throws Exception
     */
    public function getByEmail(string $email): array
    {
        $email = strtolower($email);
        return parent::getOneByCondition([
            'email' => $email,
            'status' => 1,
        ]);
    }


    /**
     * @throws Exception
     */
    public function checkUserExists(string $field,string $value, string $status = "active"): bool
    {
        if($field == 'email') {
            $value = strtolower($value);
        }
        $condition = [$field => $value];
        if ($status != "" && in_array($status, array_keys($this->config::$status))) {
            $condition['status'] = $this->config::$status[$status];
        }
        $user = parent::getOneByCondition($condition, ['_id']);
        return !empty($user);
    }


}