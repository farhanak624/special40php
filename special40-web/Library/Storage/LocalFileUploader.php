<?php

namespace Library\Storage;

use App\ResponseCodes;
use Exception;
use Library\Tools\Debug;


class LocalFileUploader
{
    /**
     * @throws Exception
     */
    public function uploadFile(array $file, string $fileName = "", string $path = "", array $fileTypes = ["image", "pdf"]): string
    {
        if (empty($file["name"]) || empty($file["tmp_name"])) {
            throw new Exception("File is invalid", ResponseCodes::$badRequest['code']);
        }

        $extension = pathinfo($file["name"], PATHINFO_EXTENSION);
        $isFileTypeValid = false;

        foreach ($fileTypes as $type) {
            if ($type === "image" && getimagesize($file["tmp_name"]) !== false) {
                $isFileTypeValid = true;
                break;
            }

            if ($type === "pdf" && $extension === "pdf") {
                $isFileTypeValid = true;
                break;
            }
        }

        if (!$isFileTypeValid) {
            $problematicFileTypes = [
                'php', 'html', 'js', 'css', 'py', 'java', 'c', 'cpp', 'cs', 'ts', 'json', 'xml', 'yml', 'yaml', 'env', 'htaccess', 'sh', 'bash', 'exe', 'com', 'cmd', 'bat', 'zip', 'rar', 'tar', 'gz', 'sys', 'dll', 'so'
            ];
            if (in_array($extension, $problematicFileTypes)) {
                throw new Exception("Invalid File Type", ResponseCodes::$validationError['code']);
            }
        }
        /*if($fileName != ""){
            $tempFileName = $fileName;
            $fileName = pathinfo($tempFileName, PATHINFO_FILENAME);
            if(preg_match('/[^a-zA-Z0-9_-]/', $fileName)){
                Debug::dumpAndDie($fileName);
                throw new Exception("Invalid File Name", ResponseCodes::$validationError['code']);
            }
        }*/

        $fileName = $fileName ?: uniqid();
        $targetFile = $path . $fileName . ".$extension";
       /* Debug::dumpAndDie($targetFile);*/

        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        if(file_exists($targetFile)){
            unlink($targetFile);
        }
        /*Debug::dumpAndDie($file["tmp_name"]);*/
        if (!move_uploaded_file($file["tmp_name"], $targetFile)) {
            throw new Exception("Failed to upload file", ResponseCodes::$internalError['code']);
        }

        if (!chmod($targetFile, 0444)) {
            throw new Exception("Failed to set file permissions", ResponseCodes::$internalError['code']);
        }

        return str_replace($_SERVER['DOCUMENT_ROOT'], "", $targetFile);
    }
}