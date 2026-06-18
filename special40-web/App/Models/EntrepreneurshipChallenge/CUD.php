<?php

namespace App\Models\EntrepreneurshipChallenge;

use App\Models\EntrepreneurshipChallenge\Config;
use App\ResponseCodes;
use Exception;
use Library\Storage\LinodeObjectStorage;
use Library\Tools\ImageCompressor;
use Library\Tools\JWTWrapper;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }
    public function insert(string $data):string
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $data['customer'] = JWTWrapper::getPayload()['id'];
        return parent::create($data);
    }

    /**
     * @throws Exception
     */
    public function updateData(string $id,string $data, array $files): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $updateData = $data;
        $updateData['participants_documents'] = [];
        foreach ($files as $fileName => $file) {
            if($files[$fileName] == null || empty($file['tmp_name'])) {
                continue;
            }
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $approvedExtensions = ['jpg', 'jpeg', 'png','webp', 'pdf', 'pptx'];
            if(!in_array($extension, $approvedExtensions)) {
                throw new Exception("Invalid File Type", ResponseCodes::$validationError['code']);
            }
            if($extension != 'pdf' && $extension != 'pptx') {
                (new ImageCompressor)->compress($files[$fileName], [
                    'quality' => 75,
                    'maxWidth' => 500,
                    'maxHeight' => 500,
                    'ratio' => 'auto',
                    'convertToJpg' => true
                ]);
            }
            $filePath = $file['tmp_name'];
            $key = 'special-forty/entrepreneurship-challenge/' . $id. '/' .$fileName.".".$extension;
            $result = (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $filePath);
            $updateData['participants_documents'][$fileName] = $result['ObjectURL'];
        }
        parent::update($id,  $updateData);
        return $id;
    }
    /*public function uploadParticipantsIds(string $data, array $files): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);

        $id = parent::create( $data);

        $updateData['participants_documents'] = [];
        foreach ($files as $fileName => $file) {
            if($fileName == 'group_photo' && $files[$fileName] == null) {
                continue;
            }
           if($fileName != 'business_plan') {
               (new ImageCompressor)->compress($files[$fileName], [
                   'quality' => 75,
                   'maxWidth' => 500,
                   'maxHeight' => 500,
                   'ratio' => 'auto',
                   'convertToJpg' => true
               ]);
           }
            $filePath = $file['tmp_name'];
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $key = 'special-forty/entrepreneurship-challenge/' . $id. '/' .$fileName.".".$extension;
            $result = (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $filePath);
            $updateData['participants_documents'][$fileName] = $result['ObjectURL'];
        }
        parent::update($id,  $updateData);
        return $id;
    }*/

}