<?php

namespace App\Models\PurchasedCourses;

use Library\Base\MongoDB\Counters;
use Library\Tools\JWTWrapper;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;
use Core\View;

class Certificate
{
    public function createCertificate(string $purchased_course, string $certificate): array
    {
        $user = (new JWTWrapper())->getPayload();
        $mongo = MongoWrapper::getInstance();
        $collection = $mongo->getCollection('certificates');
        $certificateDBData = $collection->findOne(['purchased_course' => $purchased_course, 'certificate' => $certificate,'student'=>$user['id']]);
        if (!empty($certificateDBData)) {
            return [
                'name' => $certificateDBData['name'],
                'id' => $certificateDBData['id'],
                'certificate_issuing_date' => $certificateDBData['certificate_issuing_date'],
                'already_issued' => true
            ];
        }else{
            $issuingDate = date('Y-m-d');
            $result = $collection->insertOne([
                'purchased_course' => $purchased_course,
                'certificate' => $certificate,
                'student' => $user['id'],
                'name' => $user['name'],
                'certificate_issuing_date' => $issuingDate
            ]);
            $certificateID = $this->createCertificateID((string)$result->getInsertedId());
            $collection->updateOne(['_id' => $result->getInsertedId()], ['$set' => ['id' => $certificateID]]);
            return [
                'name' => $user['name'],
                'id' => $certificateID,
                'certificate_issuing_date' => $issuingDate,
                'already_issued' => false
            ];
        }
    }

    private function createCertificateID($id)
    {
        $number = (new Counters())->increment('certificate_zoho_uae_online');
        $increment = 10000;
        $certificateID = $increment + $number;
        $year = (new \DateTime())->format('y');
        $month = (new \DateTime())->format('m');
        return 'SP40'.$year.$month.$certificateID;
    }
}