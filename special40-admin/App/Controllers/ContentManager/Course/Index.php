<?php
namespace App\Controllers\ContentManager\Course;

use App\Controllers\AccessControls\UserOnly;
use App\Models\ContentManager\Courses\Config;
use App\Models\ContentManager\Courses\CUD;
use App\ResponseCodes;
use Core\Controller;
use Core\View;
use Exception;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;


class Index extends Controller
{

    use UserOnly;


    /**
     * @throws \Throwable
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function indexAction() {
        $this->privileges = [
            'course-manager' => 'view-all'
        ];
        $this->getRequest = [ 
            'filter' => "",
            'page' => "",
            'search' => ""
        ];
        $this->validateRequest();
        $data = (new \App\Models\ContentManager\Courses\View())->getAll($this->get['filter'],$this->get['search'],$this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/content-manager/course/index.twig',$data);
    }

    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function viewAction() {
        $this->privileges = [
            'course-manager' => 'add'
        ];
        $this->getRequest = [
            'course' => ''
        ];
        $this->validateRequest();
        $data = [];
        if($this->get['course'] != '') {
            $data = (new \App\Models\ContentManager\Courses\View())->getByID($this->get['course']);
            $data['course'] = $this->get['course'];
        }
        View::renderTemplate('pages/content-manager/course/course-add.twig',$data);
    }

    public function courseViewAction() {
        $this->privileges = [
            'course-manager' => 'edit'
        ];   
        $this->getRequest = [ 
            'course' => 'required'
        ];
        $this->validateRequest();
        $data = (new \App\Models\ContentManager\Courses\View())->getBYID($this->get['course']);
        $data['course'] = $this->get['course'];
        View::renderTemplate('pages/content-manager/course/course-view.twig',$data);
    }

    public function createAction(){
        $this->privileges = [
            'course-manager' => 'add'
        ];
        static::$ajaxRequest= true;
        $this->postRequest = [
            'data' => "required",
        ];
        $this->filesRequest = [
            'thumbnail' => "",
            'brochure' => ""
        ];
        $this->validateRequest();

        $data = (new CUD())->createCourse($this->post['data'],$this->files['thumbnail'],$this->files['brochure']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    public function updateAction(){
        $this->privileges = [
            'course-manager' => 'edit'
        ];
        static::$ajaxRequest= true;
        $this->postRequest = [
            'data' => "required-json",
            'course' => 'required'
        ];
        $this->filesRequest = [
            'thumbnail' => "",
            'brochure' => "",
        ];
        $this->validateRequest();
        $data = (new CUD())->updateCourse($this->post['course'],$this->post['data'],$this->files['thumbnail'],$this->files['brochure']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    public function deleteAction(){
        $this->privileges = [
            'course-manager' => 'edit'
        ];
        static::$ajaxRequest= true;
        $this->postRequest = [
            'course' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->delete($this->post['course']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    public function getAction(){
        $this->privileges = [
            'course-manager' => 'view-all'
        ];
        static::$ajaxRequest= true;
        $this->postRequest = [
            'course' => 'required'
        ];
        $this->validateRequest();
        $data = (new \App\Models\ContentManager\Courses\View())->getByID($this->post['course']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    /**
     * @throws Exception
     */
    public function changeStatusAction(){
        $this->privileges = [
            'course-manager' => 'edit'
        ];
        static::$ajaxRequest= true;
        $this->postRequest = [
            'data' => '',
            'id' => ''
        ];
        $this->validateRequest();
        $data = (new CUD())->changeStatus($this->post['id'],$this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'],$data);
    }

    public function setBestSellingCoursesAction()
    {
        $this->postRequest = [
            'data' => 'required'
        ];
        $this->validateRequest();
        $result = (new CUD())->setBestSellingCourses($this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);

    }

}