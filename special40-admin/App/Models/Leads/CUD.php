<?php

namespace App\Models\Leads;

use App\Configs\Project;
use App\ResponseCodes;
use Library\Email\Mailer;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws \Exception
     */
    public function convertToCandidate(string $id): string
    {
        $leadData = (new View())->getById($id);
        $status = $leadData['status'];
        if($status == Config::$status['converted']){
            throw new \Exception("This lead has already been converted to a candidate.", ResponseCodes::$badRequest['code']);
        }
        $candidateData = [
            "name" => $leadData['name'] ?? "",
            "email" => $leadData['email'] ?? "",
            "contact_number" => $leadData['contact_number'] ?? "",
            "course" => $leadData['course'] ?? "",
            "graduation_year" => $leadData['graduation_year'] ?? "",
            "lead" => $id,
            "test_title" => "Not Attended",
            "test_mark" => "n/a"
        ];
        $candidateId = (new \App\Models\Candidates\CUD())->create(json_encode($candidateData));
        parent::update($id, json_encode(["candidate" => $candidateId]));
        parent::changeStatus($id,json_encode(["status" => "converted"]));
        return $candidateId;
    }

    public function sendWebinarRegistrationEmail(string $id): bool
    {
        $leadData = (new View())->getById($id);
        $email = $leadData['email'];
        $body = \Core\View::getHTML('email/webinar-thankyou.twig', ['lead' =>$id, 'url' => Project::getWebsiteURL()]);

        $subject = "Webinar registration confirmed - Gulf Webinar Programme";
        $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body);
        if ($mail) {
            return true;
        } else {
            throw new Exception('Email not sent', ResponseCodes::$validationError['code']);
        }
    }

    public function workshopLeadsInsert(string $data , $primary="workshop"): string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $source = $data['source'] ?? '';
        if ($source != '') {
            unset($data['source']);
        }
        $originData = [
            'primary' => $primary,
            'secondary' => 'gst_workshop_form',
        ];
        $data['origin'] = $originData;
        $data['sales_person'] = $data['sales_person'] ?? '69a535122e66c92e1f04a004';
        $data['status'] = $data['status'] ?? 0;
        $result = parent::create($data);
        return $result;
    }

}