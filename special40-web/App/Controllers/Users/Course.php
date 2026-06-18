<?php

namespace App\Controllers\Users;

use App\Controllers\AccessControls;
use App\Models\PurchasedCourses\Certificate;
use App\Models\PurchasedCourses\Config;
use App\Models\PurchasedCourses\CUD;
use App\Models\PurchasedCourses\ExamValuation;
use App\ResponseCodes;
use Core\View;
use DateTime;
use Exception;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;
use Library\Zoom\Meeting\MeetingEmbedSDK;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;


class Course extends \Core\Controller
{

    use AccessControls\UserOnly;

    /**
     * @throws Exception
     * @throws Throwable
     */
    public function indexAction()
    {
        $allCoursesData = (new \App\Models\Courses\View())->getAll()['data'];
        $allCoursesData = array_column($allCoursesData, null, 'id');

        $data = (new \App\Models\PurchasedCourses\View())->getByCondition([
            'auth_id' => (new JWTWrapper())->getPayload()['auth_id'],
            'status' => [
                '$in' => [
                    Config::$status['active'],
                    Config::$status['completed'],
                    Config::$status['blocked-due-to-non-payment'],
                ]
            ]
        ]);
        /* echo json_encode($data);exit();*/
        $payload = [
            'purchased_courses' => $data,
            'all_courses' => $allCoursesData
        ];
        $batches = [];
        foreach ($data as $value) {
            if (empty($value['batch'])) {
                continue;
            }
            $batches[] = $value['batch'];
        }
        $batchData = (new \App\Models\Batch\View())->getByCondition([
            'id' => [
                '$in' => $batches
            ]
        ]);
        $batchData = array_column($batchData, null, 'id');
        $payload['batches'] = $batchData;

        View::renderTemplate(template: "pages/user/course/index.twig", args: $payload);
    }

    public function classRoomAction()
    {
        $this->getRequest = [
            'course' => 'required'
        ];
        $this->validateRequest();
        /* echo json_encode((new Meeting())->getMeetingInfo('84331529006'));*/
        View::renderTemplate('pages/user/course/classroom.twig', $this->get);
    }

    public function profileAction()
    {
        View::renderTemplate('pages/user/course/profile.twig');
    }

    public function serverSignatureAction()
    {
        $this->getRequest = [
            'course' => 'required'
        ];
        $this->validateRequest();
       /* Debug::dumpAndDie($this->get); */
        try {
            $email = JWTWrapper::getPayload()['email'];
            $path = realpath(dirname($_SERVER['DOCUMENT_ROOT'])) . "/Data/JSON/{$this->get['course']}.json";

            /*Debug::dumpAndDie($path);*/
            $registrants = file_exists($path) ? json_decode(file_get_contents($path), true) : [];

            $registrants = array_column($registrants, null, 'email');
            $registrant = $registrants[$email] ?? "";
            if ($registrant == "") {
                $registrant = $registrants[strtolower($email)] ?? "";
            }

            if (empty($registrant)) {
                throw new Exception('User not registered for this meeting');
            }
            $meetingNumber = $registrant['meeting_id'];
            $signature = (new MeetingEmbedSDK())->generateZoomSdkSignature($meetingNumber);
            $returnData = [
                'signature' => $signature,
                'meetingNumber' => $meetingNumber,
                'role' => 0,
                'userName' => $registrant['first_name'] . ' ' . $registrant['last_name'],
                'userEmail' => $email,
                'passWord' => $registrant['pwd'],
                'tk' => $registrant['tk'],
                'joinUrl' => $registrant['join_url']
            ];
            echo static::generateResponseJson(200, $returnData);
        } catch (Exception $e) {
            echo static::generateResponseJson(500, ['error' => $e->getMessage()]);
        }
    }

    /**
     * @throws Throwable
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function viewAction()
    {
        $this->getRequest = [
            'course' => 'required',
            'id' => 'required',
            'module' => '',
            'unit' => '',
        ];
        $this->validateRequest();
        $data['details'] = (new \App\Models\Courses\View())->getByID($this->get['course']);
        $unit = [];
        if ($this->get['module'] != '' && $this->get['unit'] != '') {
            $modules = $data['details']['modules'];
            $module = [];
            foreach ($modules as $index => $moduleData) {
                if ($moduleData['id'] == $this->get['module']) {
                    $module = $moduleData;
                    break;
                }
            }

            $units = $module['units'];
            foreach ($units as $index => $unitData) {
                if ($unitData['id'] == $this->get['unit']) {
                    $unit = $unitData;
                    break;
                }
            }
        }
        if (!empty($unit)) {
            $exam = $unit['exam'] ?? [];
            if (!empty($exam)) {
                foreach ($exam as $index => $examData) {
                    $options = [];
                    $options[] = $examData['opt1'];
                    $options[] = $examData['opt2'];
                    if ($examData['opt3'] != '') {
                        $options[] = $examData['opt3'];
                    }
                    $options[] = $examData['answer'];
                    shuffle($options);
                    $unit['exam'][$index]['options'] = $options;
                }
            }
        }
        $data['course'] = (new \App\Models\PurchasedCourses\View())->getByID($this->get['id']);
        $purchaseStatus = $data['course']['status'];

        $user = JWTWrapper::getPayload()['auth_id'];
        $purchasedAuthId = $data['course']['auth_id'];
        if ($user != $purchasedAuthId) {
            header("location: /user/purchased-courses");
        }

        if ($purchaseStatus != \App\Models\PurchasedCourses\Config::$status['active']) {
            header("location: /user/purchased-courses");
        }


        $data['module'] = $this->get['module'];
        $data['unit'] = $this->get['unit'];
        $data['unitData'] = $unit;
        $data['purchased_course'] = $this->get['id'];

        $batchStarted = false;
        if ($data['unit'] && $data['module']) {
            $batchStarted = true;
        }

        if ($batchStarted) {
            $status = \App\Models\Batch\Config::$status['filled'];
        } else {
            $status = \App\Models\Batch\Config::$status['active'];
        }

        if (isset($data['course']['batch'])) {
            $data['batch'] = (new \App\Models\Batch\View())->getOneByCondition([
                'id' => $data['course']['batch'],
                'course_id' => $data['details']['id']
            ]);
            $courseSchedule = $data['batch']['course_schedule'];
            $courseSchedule = array_values($courseSchedule);
            $courseSchedule = array_column($courseSchedule, null, "module");

            $nextClass = null;
            $today = date("Y-m-d");
            foreach ($courseSchedule as $module => $classData) {
                if (empty($classData['date'])) continue;
                $classDate = $classData['date'];
                if ($classDate >= $today) {
                    $nextClass = $classData['date'];
                    break;
                }
            }
            $data['next_class'] = $nextClass;
            $data['batch']['course_schedule'] = $courseSchedule;
        }


        if ($data['details']['type'] == "live") {

            View::renderTemplate(template: "pages/user/course/detailed-view/live.twig", args: $data);
        } else {

            if ($this->get['unit'] == "" && $this->get['module'] == "") {
                $progress = $data['course']['progress'] ?? [];
                $selectedModule = "";
                $selectedUnit = "";
                if (empty($progress)) {
                    $selectedModule = $data['details']['modules'][0]['id'];
                    $selectedUnit = $data['details']['modules'][0]['units'][0]['id'];
                } else {
                    foreach ($progress['modules'] as $moduleId => $moduleData) {
                        $units = $moduleData['units'];
                        foreach ($units as $unitId => $unitData) {
                            $unitProgress = $unitData['progress'] ?? 0;
                            $selectedModule = $moduleId;
                            $selectedUnit = $unitId;
                            if ($unitProgress < 80) {
                                break;
                            }
                        }
                    }
                }
                $url = "/user/purchased-courses/view?course=" . $this->get['course'] . "&module=" . $selectedModule . "&unit=" . $selectedUnit . "&id=" . $this->get['id'];
                header("location: " . $url);
            }
            $data['course_purchased_date'] = $data['course']['created_at'];

            View::renderTemplate(template: "pages/user/course/detailed-view/uae-zoho-accounting-recorded.twig", args: $data);
        }


    }

    public function viewRecordedAction()
    {
        $this->getRequest = [
            'course' => 'required',
            'id' => 'required',
            'module' => '',
            'unit' => ''
        ];
        $this->validateRequest();
        $data['details'] = (new \App\Models\Courses\View())->getByID($this->get['course']);
        $unit = [];
        if ($this->get['module'] != '' && $this->get['unit'] != '') {
            $modules = $data['details']['modules'];
            $module = [];
            foreach ($modules as $index => $moduleData) {
                if ($moduleData['id'] == $this->get['module']) {
                    $module = $moduleData;
                    break;
                }
            }

            $units = $module['units'];
            foreach ($units as $index => $unitData) {
                if ($unitData['id'] == $this->get['unit']) {
                    $unit = $unitData;
                    break;
                }
            }
        }
        if (!empty($unit)) {
            $exam = $unit['exam'] ?? [];
            if (!empty($exam)) {
                foreach ($exam as $index => $examData) {
                    $options = [];
                    $options[] = $examData['opt1'];
                    $options[] = $examData['opt2'];
                    if ($examData['opt3'] != '') {
                        $options[] = $examData['opt3'];
                    }
                    $options[] = $examData['answer'];
                    shuffle($options);
                    $unit['exam'][$index]['options'] = $options;
                }
            }
        }
        $data['course'] = (new \App\Models\PurchasedCourses\View())->getByID($this->get['id']);
        $purchaseStatus = $data['course']['status'];

        $user = JWTWrapper::getPayload()['auth_id'];
        $purchasedAuthId = $data['course']['auth_id'];
        if ($user != $purchasedAuthId) {
            header("location: /user/purchased-courses");
        }

        if ($purchaseStatus != \App\Models\PurchasedCourses\Config::$status['active']) {
            header("location: /user/purchased-courses");
        }


        $data['module'] = $this->get['module'];
        $data['unit'] = $this->get['unit'];
        $data['unitData'] = $unit;
        $data['purchased_course'] = $this->get['id'];

        $batchStarted = false;
        if ($data['unit'] && $data['module']) {
            $batchStarted = true;
        }

        if ($batchStarted) {
            $status = \App\Models\Batch\Config::$status['filled'];
        } else {
            $status = \App\Models\Batch\Config::$status['active'];
        }


        $data['batch'] = (new \App\Models\Batch\View())->getOneByCondition([
            'id' => $data['course']['batch'],
            'course_id' => $data['details']['id']
        ]);

        $courseSchedule = $data['batch']['course_schedule'];
        $courseSchedule = array_values($courseSchedule);
        $courseSchedule = array_column($courseSchedule, null, "module");

        $nextClass = null;
        $today = $today = date("Y-m-d");
        foreach ($courseSchedule as $module => $classData) {
            if (empty($classData['date'])) continue;
            $classDate = $classData['date'];
            if ($classDate >= $today) {
                $nextClass = $classData['date'];
                break;
            }
        }
        $data['next_class'] = $nextClass;


        $data['batch']['course_schedule'] = $courseSchedule;

        View::renderTemplate(template: "pages/user/course/detailed-view/uae-zoho-accounting-recorded.twig", args: $data);
    }


    public function examValuationAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'course' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'data' => 'required-json',
            'purchased_course' => 'required'
        ];
        /*
         * $data = [$question] = 4answer
         *
         *
         */
        $this->validateRequest();
        $data = (new ExamValuation())->doValuation(submittedData: $this->post);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }


    public function downloadCertificateAction()
    {
        $this->getRequest = [
            'purchased_course' => 'required',
            'certificate' => 'required'
        ];
        $this->validateRequest();
        $data = (new Certificate())->createCertificate(purchased_course: $this->get['purchased_course'], certificate: $this->get['certificate']);
        if ($data['already_issued']) {
            (new CUD())->update($this->get['purchased_course'], [
                'certificate' => [
                    'id' => $data['id'],
                    'issuing_date' => $data['certificate_issuing_date']
                ]
            ]);
        }
        View::renderTemplate('pages/user/course/certificates/zoho-uae-certificate.twig', $data);
    }


    public function saveVideoProgressForRecordedAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'duration' => 'required',
            'current_time' => 'required',
            'progress' => 'required',
            'module' => 'required',
            'unit' => 'required',
            'purchased_course' => 'required'
        ];
        $this->validateRequest();

        $data = (new \App\Models\PurchasedCourses\CUD())->saveVideoProgressForRecorded(purchasedCourse: $this->post['purchased_course'], module: $this->post['module'], unit: $this->post['unit'], duration: $this->post['duration'], current_time: $this->post['current_time'], progress: $this->post['progress']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }


}

