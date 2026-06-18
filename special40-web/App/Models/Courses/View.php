<?php

namespace App\Models\Courses;


class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws \Exception
     */

    public function getExam($course,$moduleId,$unitId){

        $data = (new View())->getByID($course);
        //print_r($data);exit();
        if (empty($data)) {
            return [];
        }
        $modules = $data['modules'];

        $exam = [];

        foreach($modules as $module){
            if($module['id'] == $moduleId){
                foreach($module['units'] as $unit){
                    if($unit['id'] == $unitId){
                        $exam = $unit['exam'];
                    }
                }
            }
        }

        return $exam;

    }

}