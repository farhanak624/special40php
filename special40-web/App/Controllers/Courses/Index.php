<?php

namespace App\Controllers\Courses;

use App\Controllers\AccessControls;
use App\Models\Courses\Config;
use \Core\View;
use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;


class Index extends \Core\Controller
{

    use AccessControls\PublicAccess;

    /**
     * @throws Exception
     */
    public function indexAction()
    {

        $data = (new \App\Models\Courses\View())->getAll();
        /*$courseIds = [];
        foreach ($data['data'] as $key => $value) {
            $courseIds[] = $value['id'];
        }
        $batches = (new \App\Models\Batch\View())->getByCondition([
            'course_id' => [
                '$in' => $courseIds
            ],
            'status' => \App\Models\Batch\Config::$status['active']
        ]);
        $data['batches'] = array_column($batches, null, 'course_id');*/
        /*Debug::dumpAndDie($data);*/
        View::renderTemplate(template: "pages/courses/index.twig", args: $data);
    }

   /* public function afmGulfAction()
    {
        View::renderTemplate(template: "pages/courses/detailed-pages/afm-gulf.twig");
    }*/



    /**
     * @throws Exception
     */
   /* public function viewAction()
    {

        $this->getRequest = [
            'id' => "required",
            "course" => "required",
        ];
        $this->validateRequest();

        $data = (new \App\Models\Courses\View())->getByID($this->get['id']);
        $courseId = $data['id'];
        $data['batch'] = (new \App\Models\Batch\View())->getOneByCondition([
            'course_template' => 'afm_gulf_online',
//            'course_id' => $courseId,
            'status' => \App\Models\Batch\Config::$status['active']
        ]);



        $coupons = (new \App\Models\Coupons\View())->getByCondition([
            'status' => \App\Models\Coupons\Config::$status['active'],
        ]);
        $data['coupons'] = $coupons;
        $viewPageName = str_replace(" ", "-", strtolower(htmlspecialchars_decode(urldecode($data['course_name']))));
        View::renderTemplate(template: "pages/courses/detailed-pages/$viewPageName.twig", args: $data);
    }*/

    public function viewCourseAction()
    {

        $course = $this->routeParams['course'];
        $data = (new \App\Models\Courses\View())->getByID($course);


        if($course == "afm_gulf_online"){
            $data['batch'] = (new \App\Models\Batch\View())->getOneByCondition([
                'course_template' => 'afm_gulf_online',
                'status' => \App\Models\Batch\Config::$status['active']
            ]);
        }



        $coupons = (new \App\Models\Coupons\View())->getByCondition([
            'status' => \App\Models\Coupons\Config::$status['active'],
        ]);
        $data['coupons'] = $coupons;


        $viewPageName = str_replace(" ", "-", strtolower($data['course_name']));

        View::renderTemplate(template: "pages/courses/detailed-pages/$viewPageName.twig", args: $data);
    }

    public function courseAction()
    {
        $course = "afm_india";

        $data = (new \App\Models\Courses\View())->getByID($course);

        if (!$data || !isset($data['course_name'])) {
            throw new \Exception("Course not found");
        }

        $viewPageName = str_replace(" ", "-", strtolower($data['course_name']));

        View::renderTemplate(
            template: "pages/courses/course.twig",
            args: $data
        );
    }



    /*public function afmGulfAction()
    {

        $this->getRequest = [
            'id' => "required",
            "course" => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Courses\View())->getByID('68075ddd86635f4ef173c264');
        $courseId = '68075ddd86635f4ef173c264';
        $data['batch'] = (new \App\Models\Batch\View())->getOneByCondition([
            'course_id' => $courseId,
            'status' => \App\Models\Batch\Config::$status['active']
        ]);
        $coupons = (new \App\Models\Coupons\View())->getByCondition([
            'status' => \App\Models\Coupons\Config::$status['active'],
        ]);
        $data['coupons'] = $coupons;
        $viewPageName = str_replace(" ", "-", strtolower(htmlspecialchars_decode(urldecode($data['afm_gulf']))));
        View::renderTemplate(template: "pages/courses/detailed-pages/$viewPageName.twig", args: $data);
    }
    */

    public function downloadBrochureAction()
    {
        $this->getRequest = [
            'category' => '',
            'sub' => '',
            'plan' => '',
            'type' => '',
            'name' => '',
            'support' => '',
            'country' => '',
            'id' => '',
            'certificate' => '',
            'extra_certificate' => ''
        ];
        $this->postRequest = [
            'first_name' => '',
            'last_name' => '',
            'contact_number' => '',
            'email' => '',
            'nationality' => '',
            'residence' => '',
            'qualification' => '',
            'qualification_details' => '',
        ];
        $this->validateRequest();
        $data = $this->get;
        $data = array_merge($data, $this->post);
        foreach ($data as $key => $value) {
            if ($value == '') {
                unset($data[$key]);
            }
        }
        $course = (new Course())->get(id: $this->get['id']);
        $data['course'] = $course['course_name'];
        $result = (new \App\Models\Contact())->formSubmit(data: json_encode($data), section: 'download_brochure', leadType: 'course');
        $brochure = $course['brochure'] ?? [
            'url' => ""
        ];

        echo static::generateResponseJson(ResponseCodes::$success['code'], ['brochure' => $brochure, 'result' => $result]);

    }


    /*url: '/courses/applyCoupon',
                    data: {
                        coupon: couponCode,
                        amount: amount
                    },*/

    public function applyCouponAction(): void
    {
        static::$ajaxRequest = true;
        $this->postRequest = [
            'coupon' => 'required',
            'amount' => 'required'
        ];
        $this->validateRequest();
        $result = (new \App\Models\Coupons\Apply())->applyCoupon($this->post['coupon'], $this->post['amount']);
        echo static::generateResponseJson(ResponseCodes::$success['code'], $result);
    }


}

?>
