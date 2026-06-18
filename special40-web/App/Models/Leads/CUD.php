<?php

namespace App\Models\Leads;

use App\Models\Leads\Config;
use Exception;
use Library\Email\Mailer;
use Library\Tools\Debug;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws Exception
     */

    public function insertMetaLeads(array $leadData)
    {
        if (!empty($leadData['phone_number'])) {
            $leadData['phone_number'] = preg_replace('/^p:\s*/i', '', $leadData['phone_number']);
            $leadData['phone_number'] = trim($leadData['phone_number']);
        }
        $map = [
            'full_name'    => 'name',
            'phone_number' => 'contact_number',
           /* 'any_other_details_you_wanted_to_share_before_our_call?' => 'details_wanted_to_share_before_call',
            'preferred_time_to_call_you.' => 'preferred_time'*/
        ];
       


        foreach ($map as $from => $to) {
            if (isset($leadData[$from])) {
                $leadData[$to] = $leadData[$from];
                unset($leadData[$from]);
            }
        }

        $platform = $leadData['platform'] ?? 'fb';
        unset($leadData['platform']);

        $leadData['origin'] = [
            'primary'   => 'ad',
            'secondary' => $platform,
        ];

        $leadData['course'] = 'afm_india';
        return parent::create($leadData);
    }


    public function insert(string $data):string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $source = $data['source'] ?? '';
        if($source != ''){
            unset($data['source']);
        }
        $originData = [
            'primary' => 'website',
            'secondary' => $source,
        ];
        $data['origin'] = $originData;
        return parent::create($data);
    }
    public function landingPageInsert(string $data):string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $source = $data['source'] ?? '';
        if($source != ''){
            unset($data['source']);
        }
        $originData = [
            'primary' => 'landing_page',
            'secondary' => $source,
        ];
        $data['origin'] = $originData;
        $result =  parent::create($data);
//        $emailContent = \Core\View::getHTML('email/thank-you-emails/free-webinar-afm-india.twig');
//        Mailer::sendEmail(to: $data['email'], subject: 'Webinar registration confirmed - India Webinar Programme', message: $emailContent);
        return $result;
    }
    public function afmGulfLandingPageInsert(string $data):string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $source = $data['source'] ?? '';
        if($source != ''){
            unset($data['source']);
        }
        $originData = [
            'primary' => 'landing_page',
            'secondary' => $source,
        ];
        $data['origin'] = $originData;
        $result =  parent::create($data);
        $emailContent = \Core\View::getHTML('email/thank-you-emails/free-webinar-afm-gulf.twig');
        Mailer::sendEmail(to: $data['email'], subject: 'Webinar registration confirmed - AFM Gulf Webinar Programme', message: $emailContent);
        return $result;
    }


}