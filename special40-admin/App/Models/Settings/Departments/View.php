<?php

namespace App\Models\Settings\Departments;


use App\Models\Settings\Departments\Config as SettingsConfig;


class View extends \Library\Base\MongoDB\View
{

    public function __construct()
    {
        $this->config = new SettingsConfig();
    }

    public function getDepartments(): array
    {
        return parent::distinct('department',['status' => SettingsConfig::$status['active']]);
    }

    public function getDesignations(string $department): array
    {
        return parent::distinct('designation',[
            'department' => $department,
            'status' => SettingsConfig::$status['active']
        ]);
    }


/*    public function getDepartmentsWithPrivileges(): array
    {
        $data =  parent::getByCondition([
            'status' => SettingsConfig::$status['active']
        ],[
            'department' => 1,
            'privileges' => 1,
        ]);
        $returnData = [];
        foreach ($data as $department){
            $returnData[$department['department']] = $department['privileges'];
        }
        return $returnData;
    }*/


    public function getPrivileges(string $department, string $designation): array
    {
        $data = parent::getOneByCondition([
            'department' => $department,
            'designation' => $designation
        ],[
            'privileges' => 1
        ]);
        if(empty($data)){
            return [
                'privileges' => [],
                'id' => "null"
            ];
        }
        $privileges = $data['privileges'] ?? [];
        foreach ($privileges as $index => $privilege){
            if($privilege == ""){
                unset($privileges[$index]);
            }
        }
        return [
            'privileges' => $privileges,
            'id' => (string)$data['_id']
        ];
    }



}