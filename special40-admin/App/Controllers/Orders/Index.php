<?php

namespace App\Controllers\Orders;

use App\Controllers\AccessControls\UserOnly;
use App\Models\Orders\Config;
use App\Models\Orders\CUD;
use App\Models\Orders\Export;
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
            'orders' => 'view-all'
        ];

        $this->getRequest = [
            'filter' => "",
            'page' => "",
            'search' => "",
            'limit' => ''
        ];
        $this->validateRequest();
        $data = (new \App\Models\Orders\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit : $this->get['limit'],page: $this->get['page']);
        $orders = $data['data'];
        $students = [];
        foreach ($orders as $order) {
            if(!empty($order['auth_id'])) {
                $students[] = $order['auth_id'];
            }
        }
        $students = array_unique($students);
        $students = array_values($students);
        $studentsData = (new \App\Models\OnlineStudents\View())->getByCondition([
            'auth_id' => [
                '$in' => $students
            ]
        ],projection: [
            "name" => 1,
            "email" => 1,
            "contact_number" => 1,
            "auth_id" => 1
        ]);
       /* Debug::dumpAndDie($studentsData);*/

        $studentsData = array_column($studentsData, null, 'auth_id');
        $data['students'] = $studentsData;
        $data['batches'] = (new \App\Models\Batch\View())->distinct('id',[
            'status' =>[
                '$in' => [
                    \App\Models\Batch\Config::$status['active'],
                    \App\Models\Batch\Config::$status['completed'],
                    \App\Models\Batch\Config::$status['filled']
                ]
            ]
        ]);
        $data['courses'] = (new \App\Models\ContentManager\Courses\View())->distinct('id',[
            'status' => \App\Models\ContentManager\Courses\Config::$status['active']
        ]);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/orders/index.twig', $data);
    }

    public function viewAction(): void
    {
        $this->privileges = [
            'orders' => 'view-all'
        ];

        $this->getRequest = [
            'id' => 'required',
        ];
        $this->validateRequest();

        $order = (new \App\Models\Orders\View())->getByID($this->get['id']);


        if (!$order) {
            throw new \Exception("Order not found.");
        }

        $data = [];

        $data['order'] = $order;

        $data['activeItemId'] = $this->get['id'];
        $authId = $order['auth_id'] ?? null;
        $studentId = $order['student'] ?? null;
        $data['studentDetails'] = [];
        if ($authId) {
            $studentDetails = (new \App\Models\OnlineStudents\View())->getByCondition([
                'auth_id' => $authId
            ], projection: [
                "name" => 1,
                "email" => 1,
                "contact_number" => 1,
                "auth_id" => 1
            ]);
            $data['studentDetails'] = $studentDetails[0] ?? [];
        }
        $data['courseDetails'] = (new \App\Models\ContentManager\Courses\View())->getByID($data['order']['course'] ?? null,
            projection: [
                'modules' => 1,
                'duration' => 1,
                'course_name' => 1,
                'type' => 1,
                '_id' => 1,
            ]
        );

        $data['student'] = $studentId ? (new \App\Models\Students\View())->getByID($studentId) : [];
        $data['sectionName'] = Config::$sectionName;
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/orders/view.twig', $data);
    }


    public function changeStatusAction(): void
    {
        $this->privileges = [
            'orders' => 'edit'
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

    public function uploadCertificateAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'student' => 'required'
        ];
        $this->filesRequest = [
            'file' => 'required'
        ];
        $this->validateRequest();

        $studentId = $this->post['student'];
        $file = $this->files['file'];

        $data = (new CUD())->addCertificate($studentId, $file);

        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }


    public function deleteCertificateAction()
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'student' => 'required'
        ];
        $this->validateRequest();
        $data = (new CUD())->deleteCertificate($this->post['student']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $data);
    }


}