<?php

namespace App\Models\Candidates;


use App\Models\Candidates\Config;
use App\Models\Candidates\CUD;
use Exception;
use Library\Storage\LinodeObjectStorage;
use Library\Tools\Debug;
use Library\Tools\ImageCompressor;

class Application extends \Library\Base\MongoDB\CUD
{
    public function __construct()
    {
        $this->config = new Config();
    }


    /**
     * @throws Exception
     */
    public function uploadApplication(string $id, string $data, array $files): bool
    {
        $data = json_decode(htmlspecialchars_decode($data), true);
        $data['documents'] = [];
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
            $key = 'special-forty/' . $id . '/' . $fileName.".".$extension;
            $result = (new LinodeObjectStorage('customer-documents'))->uploadDocument($key, $filePath);
            $data['documents'][$fileName] = $result['ObjectURL'];
        }
        $result = parent::update($id, $data, createLog: false);
        (new CUD())->changeStatus($id, json_encode([
            'status' => 'application-submitted',
        ]));
        return $result;
    }
}