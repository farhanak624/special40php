<?php

namespace App\Controllers\Leads;

use App\Controllers\AccessControls\UserOnly;
use App\Models\Leads\Config;
use App\Models\Leads\CUD;
use App\Models\Leads\Export;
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
            'leads' => [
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


        $data = (new \App\Models\Leads\View())->getAllCommonLeads(filter: $this->get['filter'], search: $this->get['search'], limit: $this->get['limit'], page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/leads/index.twig', $data);
    }

    public function freeWebinarAfmGulfAction(): void
    {
        $this->privileges = [
            'leads' => [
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

        $filter = \Library\Base\MongoDB\View::processFilterAndSearchString($this->get['filter']);
        $filter['source'] = [
            '$in' => [
                'free_webinar_afm_gulf_july_2025',
                'free_webinar_afm_gulf_16_september_2025',
                'free_webinar_afm_india_august_2025'
            ]
        ];
        $this->get['filter'] = \Library\Base\MongoDB\View::createFilterAndSearchString($filter);
        $data = (new \App\Models\Leads\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit: $this->get['limit'], page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/leads/index.twig', $data);
    }

    public function freeWebinarAfmIndiaAction(): void
    {
        $this->privileges = [
            'leads' => [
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

        $filter = \Library\Base\MongoDB\View::processFilterAndSearchString($this->get['filter']);
        $filter['origin.secondary'] = 'free_webinar_afm_india_august_2025';
        $this->get['filter'] = \Library\Base\MongoDB\View::createFilterAndSearchString($filter);
        $data = (new \App\Models\Leads\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit: $this->get['limit'], page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/leads/index.twig', $data);
    }

    public function collegeLeadsAction(): void
    {
        $this->privileges = [
            'leads' => [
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

        $filter = \Library\Base\MongoDB\View::processFilterAndSearchString($this->get['filter']);
        $filter['source'] = 'college_visit';
        $filter['status'] = Config::$status['prospect'];
        $this->get['filter'] = \Library\Base\MongoDB\View::createFilterAndSearchString($filter);
        $data = (new \App\Models\Leads\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit: $this->get['limit'], page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/leads/college-leads.twig', $data);
    }

    public function workshopLeadsAction(): void
    {
        $this->privileges = [
            'leads' => [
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

        $filter = \Library\Base\MongoDB\View::processFilterAndSearchString($this->get['filter']);
        $filter['source'] = ['$in' => ['gst_workshop', 'gst_workshop_form']];
//        $filter['status'] = Config::$status['prospect'];
        $this->get['filter'] = \Library\Base\MongoDB\View::createFilterAndSearchString($filter);
        $data = (new \App\Models\Leads\View())->getAll(filter: $this->get['filter'], search: $this->get['search'], limit: $this->get['limit'], page: $this->get['page']);
        $data['statusColorCodes'] = Config::$statusColorCodes;
        $data['exportMap'] = Config::$exportMap;
        View::renderTemplate('pages/leads/workshop-leads.twig', $data);
    }


    /**
     * @throws Exception
     * @throws Throwable
     */

    public function addAction(): void
    {
        $this->privileges = [
            'leads' => 'add'
        ];
        View::renderTemplate('pages/leads/create.twig');
    }


    /**
     * @throws Exception
     * @throws Throwable
     */
    public function viewAction(): void
    {
        $this->privileges = [
            'leads' => 'view-all'
        ];
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $data = (new \App\Models\Leads\View())->getByID($this->get['id']);
        $data['sectionName'] = Config::$sectionName;
        $data['logs'] = (new Logger())->get($data['sectionName'], $this->get['id']);
        $data['notes'] = (new Notes())->get($data['sectionName'], $this->get['id']);
        $data['followups'] = (new Followups())->get($data['sectionName'], $this->get['id']);
        $data['statusList'] = Config::$status;
        $data['statusColorCodes'] = Config::$statusColorCodes;
        View::renderTemplate('pages/leads/view.twig', $data);
    }

    /**
     * @throws Exception
     */
    public function createAction(): void
    {
        $this->privileges = [
            'leads' => 'add'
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
            'leads' => 'edit'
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
    public function assignHandlerAction(): void
    {
        $this->privileges = [
            'leads' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
            "data" => "required-json"
        ];
        $this->validateRequest();
        $data = json_decode(htmlspecialchars_decode($this->post['data']), true);
        $data['designation'] = $data['designation'] ?? 'handler';
        $this->post['data'] = json_encode($data);
        $result = (new CUD())->assignStaff($this->post['id'], $this->post['data']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function changeStatusAction(): void
    {
        $this->privileges = [
            'leads' => 'edit'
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

    /**
     * @throws Exception
     */
    public function convertToCandidateAction(): void
    {
        $this->privileges = [
            'leads' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->postRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $result = (new CUD())->convertToCandidate($this->post['id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    public function sendWebinarRegistrationEmailAction(): void
    {
        $this->privileges = [
            'leads' => 'edit'
        ];
        static::$ajaxRequest = true;
        $this->getRequest = [
            'id' => "required",
        ];
        $this->validateRequest();
        $result = (new CUD())->sendWebinarRegistrationEmail($this->get['id']);
        echo self::generateResponseJson(ResponseCodes::$success['code'], $result);
    }

    /**
     * @throws Exception
     */
    public function exportToExcelAction()
    {

        $this->privileges = [
            'leads' => 'download'
        ];
        static::$ajaxRequest = true;

        $this->getRequest = [
            'filter' => "",
            'search' => "",
            'page' => "",
            'limit' => "",
            'selectedColumns' => "required"
        ];
        $this->validateRequest();
        $filter = \Library\Base\MongoDB\View::processFilterAndSearchString($this->get['filter']);
        if (empty($filter['origin.secondary'])) {
            if (!empty($filter['source'])) {
                $filter['origin.secondary'] = $filter['source'];
                unset($filter['source']);
            } elseif (str_contains($_SERVER['HTTP_REFERER'] ?? '', '/leads/free-webinar-afm-gulf')) {
                $filter['source'] = [
                    '$in' => [
                        'free_webinar_afm_gulf_july_2025',
                        'free_webinar_afm_gulf_16_september_2025',
                        'free_webinar_afm_india_august_2025'
                    ]
                ];
            }
            elseif (str_contains($_SERVER['HTTP_REFERER'] ?? '', '/leads/college-leads')) {
                $filter['source'] = 'college_visit';
                $filter['status'] = Config::$status['prospect'];
            }
            elseif (str_contains($_SERVER['HTTP_REFERER'] ?? '', '/leads/workshop-leads')) {
                $filter['source'] = 'gst_workshop';
                $filter['status'] = Config::$status['prospect'];
            } else {
                $filter['origin.secondary'] = [
                    '$nin' => ['free_webinar_afm_gulf_july_2025', 'free_webinar_afm_india_august_2025', 'free_webinar_afm_gulf_16_september_2025', 'college_visit', 'gst_workshop', 'gst_workshop_form']
                ];

            }
        }

        $this->get['filter'] = \Library\Base\MongoDB\View::createFilterAndSearchString($filter);
        (new Export())->toExcel($this->get['selectedColumns'], $this->get['filter'], $this->get['search'], $this->get['page'], $this->get['limit'] ?? 5000);
    }


}