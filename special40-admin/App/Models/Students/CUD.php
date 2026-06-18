<?php

namespace App\Models\Students;


use App\Configs\Email;
use App\Configs\Project;
use MongoDB\BSON\ObjectId;
use PHPMailer\PHPMailer\Exception;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function update(string $id, array|string $data, string $logTitle = "update", bool $upsert = false, bool $createLog = true): bool
    {
        return parent::update($id, $data, $logTitle, $upsert, false);
    }

    /**
     * @throws Exception
     * @throws SyntaxError
     * @throws \Throwable
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function sendProfileFormLink(string $batch_id)
    {
        $students = (new View())->getByCondition([
            'batch_id' => $batch_id,
            'profile_form_link_send' => [
                '$ne' => true
            ]
        ], [
            'email' => 1,
            'name' => 1
        ]);

        $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
        $credentials = Email::getEmailCredentials();
        $mail->isSMTP();
        $mail->Host = $credentials['server'];
        $mail->SMTPAuth = true;
        $mail->Username = $credentials['email'];
        $mail->Password = $credentials['password'];
        $mail->SMTPAutoTLS = false;
        $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = $credentials['port'];
        $mail->CharSet = 'UTF-8';
        $mail->setFrom($credentials['email'], 'Special40');
        $mail->Subject = 'Complete Your Profile';
        $mail->SMTPKeepAlive = true;
        $mail->isHTML(true);
        $sentIds = [];
        $failedIds = [];
        foreach ($students as $student) {
            if (empty($student['email'])) {
                $failedIds[] = $student['_id'];
                continue;
            }
            $hash = hash(
                'sha256',
                $batch_id . '|' . $student['_id'] . '|n9X7f@bvipurtyp2gh*mvpo34@T3bW1eC^U8oY6'
            );
            $student['link'] =
              Project::getWebsiteURL()  ."/offline-student/profile?batch_id={$batch_id}&student_id={$student['_id']}&hash={$hash}";

            $content = \Core\View::getHTML(
                'email/offline-students-profile-link.twig',
                $student
            );
            $mail->clearAllRecipients();
            $mail->addAddress($student['email'], $student['name']);
            if(Project::$production){
                $mail->addCC('lakshmi@special40.com');
                $mail->addCC('adhil@special40.com');
                $mail->addCC('accounts@capitaire.com'); 
            }else{
                $mail->addCC('nayana@markventas.com');
            }
            $mail->Body = $content;
            try {
                $mail->send();
                $sentIds[] = $student['_id'];
            } catch (\Throwable $e) {
                $failedIds[] = $student['_id'];
            }
        }
        $mail->smtpClose();
        if (!empty($sentIds)) {
            (new CUD())->updateByCondition([
                'batch_id' => $batch_id,
                '_id' => [
                    '$in' => array_map(function ($id) {
                        return new ObjectId($id);
                    }, $sentIds)
                ]], [
                    'profile_form_link_send' => true
                ]
            );
        }
        if (!empty($failedIds)) {
            (new CUD())->updateByCondition([
                'batch_id' => $batch_id,
                '_id' => [
                    '$in' => array_map(function ($id) {
                        return new ObjectId($id);
                    }, $failedIds)
                ]], [
                    'profile_form_link_send' => false
                ]
            );
        }
        return true;
    }

}