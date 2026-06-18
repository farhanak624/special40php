<?php

namespace App\Controllers;

use App\Configs\Project;
use App\Controllers\AccessControls\PublicAccess;
use App\Models\Candidates\Config;
use Core\Controller;
use Library\Databases\SQLite\Wrapper;
use Library\Tools\Debug;
use MongoDB\BSON\ObjectId;

class DataChanger extends Controller
{
    use PublicAccess;

    /*public function addPaymentScheduleDataToCandidateAction(){
        Project::$production = true;
        $batches = (new \App\Models\Batch\View())->getByCondition([]);
        $batches = array_column($batches, null, 'id');

        $candidates = (new \App\Models\Candidates\View())->getByCondition([]);

        echo "Total Candidates: ".count($candidates)."<br>";
        $nonUpdatedCandidates = 0;
        foreach ($candidates as $candidate){
            if(empty($candidate['batch_id'])){
                echo "Batch not found for Candidate id: ". $candidate['_id']."<br>";
                $nonUpdatedCandidates++;
                continue;
            }
            $batch = $batches[$candidate['batch_id']] ?? null;
            if(!$batch){
                echo "Batch details not found for Batch id: ". $candidate['batch_id']."<br>";
                $nonUpdatedCandidates++;
                continue;
            }
            $paymentData = $batch['payment_schedule'];

            $statusHistory  = $candidate['status_history'];
            $firstPaymentDate = "";
            foreach ($statusHistory as $status){
                if($status['status'] == Config::$status['welcome-email-sent']){
                    $timestamp = \Library\Databases\MongoDB\Wrapper::getFormattedDate($status['updated_at']);
                    if(!$timestamp){
                        echo "Timestamp not found for Candidate id: ". $candidate['_id']."<br>";
                        $nonUpdatedCandidates++;
                        continue;
                    }
                    $firstPaymentDate = date('Y-m-d', strtotime($timestamp.' +3 days'));
                    break;
                }
            }
            if($firstPaymentDate != ""){
                $paymentData[0]['last_date'] = $firstPaymentDate;
            }
            (new \App\Models\Candidates\CUD())->updateByCondition(['_id' => new ObjectId($candidate['_id'])], [
                'payments' => $paymentData
            ]);
        }
        echo "Total Candidates not updated: ".$nonUpdatedCandidates;
    }*/

}