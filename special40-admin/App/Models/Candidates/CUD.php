<?php

namespace App\Models\Candidates;


use App\Configs\Project;
use App\ResponseCodes;
use Exception;
use Library\Base\MongoDB\Logger;
use Library\Databases\MongoDB\Wrapper;
use Library\Email\Mailer;
use Library\Tools\Debug;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    /**
     * @throws Exception
     * @throws \Throwable
     */
    public function sendWelcomeEmail(string $id): bool
    {
        $candidateData = (new View())->getById($id);
        $batch = $candidateData['batch_id'] ?? null;
        if (!$batch) {
            throw new Exception('Please assign batch to candidate', ResponseCodes::$validationError['code']);
        }
        $batchData = (new \App\Models\Batch\View())->getById($batch);
        $name = $candidateData['name'];
        $email = $candidateData['email'];
        $firstPaymentDate = date('Y-m-d', strtotime('+3 days'));
        $course = $candidateData['course'];

        if($course == "afm_gulf_online" ){
            $body = \Core\View::getHTML('email/candidate/afm-gulf/online-welcome-email.twig', ['name' => $name, 'batchData' => $batchData, 'candidate' =>$id, 'url' => Project::getWebsiteURL(),'firstPaymentDate' => $firstPaymentDate]);
        }elseif($course == "afm_india"){
            $paymentURL = (new \App\Models\Orders\CUD())->startPurchasingOfflineCourse($course,$id,"","installment");
            $body = \Core\View::getHTML('email/candidate/afm-india/offline-welcome-email.twig', ['name' => $name, 'batchData' => $batchData, 'candidate' =>$id, 'url' => Project::getWebsiteURL(),'firstPaymentDate' => $firstPaymentDate ,"paymentURL" => $paymentURL]);
        }elseif ($course == "afm_india_online"){
            $body = \Core\View::getHTML('email/candidate/afm-india/online-welcome-email.twig', ['name' => $name, 'batchData' => $batchData, 'candidate' =>$id, 'url' => Project::getWebsiteURL(),'firstPaymentDate' => $firstPaymentDate]);
        }else{
            $paymentURL = (new \App\Models\Orders\CUD())->startPurchasingOfflineCourse($course,$id,"","installment");
            $body = \Core\View::getHTML('email/candidate/afm-gulf/offline-welcome-email.twig', ['name' => $name, 'batchData' => $batchData, 'candidate' =>$id, 'url' => Project::getWebsiteURL(),'firstPaymentDate' => $firstPaymentDate  ,"paymentURL" => $paymentURL]);
        }

        $subject = "Welcome to Special40";
        /*  $tempPath = '/tmp/Capitaire_QR_Code.jpg';
          if(!file_exists($tempPath)){
              file_put_contents($tempPath, file_get_contents('https://www.special40.com/images/qrcode_finspire.jpg'));
          }*/
        $tempPath = "/tmp/Capitaire_QR_Code.jpg";
        file_put_contents($tempPath, file_get_contents('https://www.special40.com/images/qrcode_finspire.jpg'));


        if(!Project::$production){
            if($course == "afm_gulf" || $course == "afm_gulf_online") {
                $cc[] = 'nayana@markventas.com';

            }else{
                $cc[] = 'nayananinetysixsolutions@gmail.com';
            }
        }else {
            if ($course == "afm_gulf" || $course == "afm_gulf_online") {
                $cc = ['adhil@special40.com', 'upanya@special40.com'];
            } else {
                $cc = ['adhil@special40.com', 'lakshmi@special40.com','arathy@special40.com'];
            }
        }
        $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body, cc: $cc);

        $paymentData = $batchData['payment_schedule'];
        $paymentData[0]['last_date'] = $firstPaymentDate;

        (new CUD())->update($id, [
            'payments' => $paymentData
        ]);

        if ($mail) {
            (new CUD())->changeStatus($id, json_encode([
                'status' => 'welcome-email-sent'
            ]));
            return true;
        } else {
            throw new Exception('Email not sent', ResponseCodes::$validationError['code']);
        }
    }
    public function addToBatch(string $id, string $data)
    {
        $data = json_decode(htmlspecialchars_decode($data), true);

        $batchId = $data['batch'];
        $batchData = (new \App\Models\Batch\View())->getById($batchId);

        $payments = [];
        if(!empty($batchData['payment_schedule'])){
            $payments = $batchData['payment_schedule'];
        }
        $updateData = [
            'batch_id' => $batchId,
            'payments' => $payments,
        ];
        $formattedId = json_decode(htmlspecialchars_decode($id));

        if (is_array($formattedId)) {
            parent::updateByCondition(['_id' => ['$in' => array_map(fn($x) => new ObjectId($x), $formattedId)]], $updateData);
        } else {
            return parent::update($id, $updateData);
        }
    }

    public function addToCourse(string $id, string $data): bool
    {
        $user = 'system';
        if ((new JWTWrapper())->checkUserLoginStatus()) {
            $user = (new JWTWrapper())->getPayload()['id'];
        }
        $mongo = new Wrapper();
        $collection = $mongo->getCollection(collectionName: $this->config::$collectionName);
        $data = json_decode(htmlspecialchars_decode($data), $data);
        $collection->updateOne(['_id' => new ObjectId($id)],
            [
                '$set' => ['course' => $data['course']],
            ] 
        );
        (new Logger())->insert(section: $this->config::$sectionName, sectionID: $id, type: 'course', title: "Added to Course", logData: $data['note'] ?? "", user: $user);
        return true;
    }
    public function sendConfirmationEmail(string $id)
    {
        $candidateData = (new View())->getById($id);
        $batch = $candidateData['batch_id'] ?? null;
        if (!$batch) {
            throw new Exception('Please assign batch to candidate', ResponseCodes::$validationError['code']);
        }
        $batchData = (new \App\Models\Batch\View())->getById($batch);
        $name = $candidateData['name'];
        $email = $candidateData['email'];
        $course = $candidateData['course'];
        if($course == "afm_gulf_online" ){
            $body = \Core\View::getHTML('email/candidate/afm-gulf/online-confirmation.twig', ['name' => $name, 'batchData' => $batchData]);
        }elseif($course == "afm_india"){
            $body = \Core\View::getHTML('email/candidate/afm-india/offline-confirmation.twig', ['name' => $name, 'batchData' => $batchData]);
        }elseif ($course == "afm_india_online"){
            $body = \Core\View::getHTML('email/candidate/afm-india/online-confirmation.twig', ['name' => $name, 'batchData' => $batchData]);
        }else{
            $body = \Core\View::getHTML('email/candidate/afm-gulf/offline-confirmation.twig', ['name' => $name, 'batchData' => $batchData]);
        }
        $subject = "Welcome to Special40";
//        $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body,cc: ['nayana@capitaire.com']);
        /*if(!Project::$production){
            $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body,cc: ['nayana@markventas.com']);
        }else{
            $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body,cc: ['adhil@special40.com','lakshmi@special40.com','upanya@special40.com','arathy@special40.com']);
        }*/
        if(!Project::$production){
            if($course == "afm_gulf" || $course == "afm_gulf_online") {
                $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body,cc: ['nayana@markventas.com']);
            }else{
                $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body,cc: ['nayananinetysixsolutions@gmail.com']);
            }
        }else {
            if ($course == "afm_gulf" || $course == "afm_gulf_online") {
                $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body,cc: ['adhil@special40.com','sruthy@special40.com']);

            } else {
                $mail = Mailer::sendEmail(to: $email, subject: $subject, message: $body,cc: ['adhil@special40.com','lakshmi@special40.com','arathy@special40.com']);

            }
        }
        if ($mail) {
            (new CUD())->changeStatus($id, json_encode([
                'status' => 'confirmation-email-sent'
            ]));
            return true;
        } else {
            throw new Exception('Email not sent', ResponseCodes::$validationError['code']);
        }
    }

    public function changeStatus(string $id, string $statusData, string $nonObjectIdField = "id"): bool
    {
        $result =  parent::changeStatus($id, $statusData, $nonObjectIdField);
        $status = json_decode(htmlspecialchars_decode($statusData), true)['status'];
        if($status == "joined"){
            $candidateData = (new View())->getById($id);
            $candidateData['candidate_id'] = $id;
            $fieldsToRemove = ['_id', 'status', 'created_at', 'updated_at','created_by','updated_by','last_updated_by','last_updated_at','status_reason','status_history','status_text','declaration'];

            foreach ($fieldsToRemove as $field) {
                if(isset($candidateData[$field])){
                    unset($candidateData[$field]);
                }
            }
            (new \App\Models\Students\CUD())->create(json_encode($candidateData));
        }
        return $result;
    }


}