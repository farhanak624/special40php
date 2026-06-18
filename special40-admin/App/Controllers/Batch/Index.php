<?php

namespace App\Controllers\Batch;

use App\Configs\Project;
use App\Controllers\AccessControls\UserOnly;
use App\Models\Batch\Config;
use App\Models\Batch\CUD;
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
            'batch' => [
                'or' => ['view-all', 'view-assigned']
            ]
        ];

        $this->getRequest = [
            'filter' => "",
            'page' => "",
            'search' => "",
            'limit' => ''
        ];
        $this->validateRequest();
        $data = (new \App\Models\Batch\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit: $this->get['limit'], page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['website_url'] = Project::getWebsiteURL();
        View::renderTemplate('pages/batch/index.twig', $data);
    }

    /**
     * @throws Exception
     * @throws Throwable
     */

    public function addAction(): void
    {

        $this->privileges = [
            'batch' => 'add'
        ];
        $this->getRequest = [
            'course' => ""
        ];
        $this->validateRequest();
        $course = (new \App\Models\ContentManager\Courses\View())->getByID($this->get['course']);
        $courses = (new \App\Models\ContentManager\Courses\View())->getByCondition([
            'status' => Config::$status['active']
        ], projection: [
            'id' => 1,
            'course_name' => 1,
        ]);
        View::renderTemplate('pages/batch/create.twig', [
            'course' => $course,
            'all_courses' => $courses
        ]);
    }


    /**
     * @throws Exception
     * @throws Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'batch' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Batch\View())->getByID($this->get['id']);

        $data['course_details'] = (new \App\Models\ContentManager\Courses\View())->getByID($data['course_id']);

        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['all_courses'] = (new \App\Models\ContentManager\Courses\View())->getByCondition([
            'status' => Config::$status['active']
        ], projection: [
            'course_name' => 1,
            "total_days" => 1
        ]);
        View::renderTemplate('pages/batch/view.twig', $data);
    }

    /**
     * @throws Exception
     */
    public function createAction(): void
    {

        $this->privileges = [
            'batch' => 'add'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new CUD())->create($this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function updateAction(): void
    {
        $this->privileges = [
            'batch' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
            'id' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->update($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


    /**
     * @throws Exception
     */
    public function changeStatusAction(): void
    {
        $this->privileges = [
            'batch' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            'data' => "required-json",
        ];
        $this->validateRequest();
        $result = (new CUD())->changeStatus($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


}