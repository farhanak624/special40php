<?php

namespace App\Controllers\ContentManager\Exam;

use App\Controllers\AccessControls\UserOnly;
use App\Models\ContentManager\Exams\Config;
use App\Models\ContentManager\Exams\CUD;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Library\Base\MongoDB\Followups;
use Library\Base\MongoDB\Logger;
use Library\Base\MongoDB\Notes;
use Library\Tools\Debug;
use Throwable;

class Index extends Controller
{
    use UserOnly;

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function indexAction(): void
    {
        $this->privileges = [
            'course-manager' => "exam"
        ];

        $this->getRequest = [
            'course' => "",
            'module' => "",
            'unit' => "",
        ];
        $this->validateRequest();
        $data['courses'] = (new \App\Models\ContentManager\Courses\View())->getByCondition([
            'status' => \App\Models\ContentManager\Courses\Config::$status['active'],
            'type' => 'live'
        ], projection: [
            'course_name' => 1,
            'id' => 1,
            'modules' => 1
        ]);
        $data['course'] = $this->get['course'];
        $data['module'] = $this->get['module'];
        $data['unit'] = $this->get['unit'];
        $data['examData'] = [[]];
        $data['modules'] = [];
        $data['units'] = [];
        if($data['course'] != "" && $data['module'] != "" && $data['unit'] != "") {
            foreach ($data['courses'] as $key => $course) {
                if($course['id'] == $data['course']) {
                    foreach ($course['modules'] as $module) {
                        if($module['id'] == $data['module']) {
                            foreach ($module['units'] as $unit) {
                                if($unit['id'] == $data['unit']) {
                                    $data['examData'] = $unit['exam'] ?? [];
                                }
                                $data['units'][] = [
                                    'id' => $unit['id'],
                                    'title' => $unit['title']
                                ];
                            }
                        }
                        $data['modules'][] = [
                            'id' => $module['id'],
                            'name' => $module['name']
                        ];
                    }
                  break;
                }
            }

        }
        if(empty($data['examData'])) {
            $data['examData'] = [[]];
        }

        foreach ($data['courses'] as $key => $course) {
            unset($data['courses'][$key]['module']);
        }
        View::renderTemplate('pages/content-manager/exam/create.twig', $data);
    }


    public function getModulesAction(): void
    {
        static::$ajaxRequest = true;
        $this->getRequest = [
            'course' => "required",
        ];
        $this->validateRequest();
        $course = (new \App\Models\ContentManager\Courses\View())->getByID($this->get['course'],projection: [
            'modules.id' => 1,
            'modules.name' => 1
        ]);
        $modules = $course['modules'] ?? [];

        $returnData = [];
        foreach ($modules as $module) {
            $returnData[$module['id']] =  $module['name'];
        }
        /*Debug::dumpAndDie($returnData);*/
        echo self::generateResponseJson(ResponseCodes::$success['code'], [
            'modules' => $returnData
        ]);
    }
    public function getUnitsAction(): void
    {
        static::$ajaxRequest = true;
        $this->getRequest = [
            'course' => "required",
            'module' => "required",
        ];
        $this->validateRequest();
        $course = (new \App\Models\ContentManager\Courses\View())->getByID($this->get['course']);
        $units = [];
        foreach ($course['modules'] as $module) {
            if ($module['id'] === $this->get['module']) {
                $units = array_map(function ($unit) {
                    return [
                        'title' => $unit['title'] ?? '',
                        'id' => $unit['id'] ?? '',
                    ];
                }, $module['units'] ?? []);
                break;
            }
        }
        $returnData = [];
        foreach ($units as $unit) {
            $returnData[$unit['id']] =  $unit['title'];
        }
        echo self::generateResponseJson(ResponseCodes::$success['code'], [
            'units' => $returnData
        ]);
    }



    /**
     * @throws Exception
     */
    public function saveAction(): void
    {
        $this->privileges = [
            'course-manager' => 'exam'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => "required",
            'module' => "required",
            'unit' => "required",
            'exam' => "required-json"
        ];
        $this->validateRequest();
        $result = (new \App\Models\ContentManager\Courses\CUD())->addExam($this->post['course'], $this->post['module'], $this->post['unit'], $this->post['exam']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }



}