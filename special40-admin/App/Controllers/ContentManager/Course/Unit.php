<?php

namespace App\Controllers\ContentManager\Course;

use App\Controllers\AccessControls\UserOnly;
use App\Models\ContentManager\Courses\CUD;
use App\ResponseCodes;
use Exception;

class  Unit extends \Core\Controller
{

    use UserOnly;

    /**
     * @throws Exception
     */
    public function createAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
            'course' => 'required',
            'module' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->addUnit(id: $this->post['course'], moduleId: $this->post['module'], data: $this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    /**
     * @throws Exception
     */
    public function updateAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'data' => "required-json",
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->updateUnit(id: $this->post['course'], moduleId: $this->post['module'], unitId: $this->post['unit'], data: $this->post['data']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    /**
     * @throws Exception
     */
    public function deleteAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'unit' => 'required',
            'course' => 'required',
            'module' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->deleteUnit(id: $this->post['course'], moduleId: $this->post['module'], unitId: $this->post['unit']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    public function uploadStudyMaterialAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'title' => 'required'
        ];
        $this->filesRequest = [
            'file' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->addStudyMaterialFileToUnit(title:$this->post['title'],id: $this->post['course'], moduleId: $this->post['module'], unitId: $this->post['unit'], file: $this->files['file']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    public function deleteStudyMaterialAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'file' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->deleteStudyMaterialFile(id: $this->post['course'], moduleId: $this->post['module'], unitId: $this->post['unit'], fileId: $this->post['file']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    /**
     * @throws Exception
     */
    public function uploadDownloadableAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'title' => 'required'
        ];
        $this->filesRequest = [
            'file' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->addDownloadableFileToUnit(title:$this->post['title'],id: $this->post['course'], moduleId: $this->post['module'], unitId: $this->post['unit'], file: $this->files['file']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    /**
     * @throws Exception
     */
    public function deleteDownloadableAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'file' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->deleteDownloadableFile(id: $this->post['course'], moduleId: $this->post['module'], unitId: $this->post['unit'], fileId: $this->post['file']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    public function addQuestionAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'question' => 'required',
            'opt1' => 'required',
            'opt2' => 'required',
            'opt3' => '',
            'answer'=>'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->addQuestion(course: $this->post['course'],
            moduleId: $this->post['module'],
            unitId: $this->post['unit'],
            question: $this->post['question'],
            opt1: $this->post['opt1'],
            opt2: $this->post['opt2'],
            opt3: $this->post['opt3'],
            answer: $this->post['answer']
        );
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

    public function deleteQuestionAction(){
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'question' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->deleteQuestion(course: $this->post['course'],
            moduleId: $this->post['module'],
            unitId: $this->post['unit'],
            questionId: $this->post['question']
        );
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }

}