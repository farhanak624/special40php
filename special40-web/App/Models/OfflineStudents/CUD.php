<?php

namespace App\Models\OfflineStudents;



use Library\Storage\LinodeObjectStorage;
use Library\Tools\ImageCompressor;

class CUD extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }
    public function uploadCertificateData(string $id, string $data, array $files): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        if($files['photo']){
            (new ImageCompressor)->compress($files['photo'],[
                'quality' => 75,
                'maxWidth' => 500,
                'maxHeight' => 500,
                'ratio' => 'auto',
                'convertToJpg' => true
            ]);
        }
        foreach ($files as $fileName => $file) {
            $filePath = $file['tmp_name'];
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $key = 'special-forty/offline-classes/certificates/' . $id . '/' . $fileName.".".$extension;
            $result = (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $filePath);
            $data['certificate_details'][$fileName] = $result['ObjectURL'];
        }
        $result = parent::update($id, $data, createLog: false);
        return $result;
    }



}