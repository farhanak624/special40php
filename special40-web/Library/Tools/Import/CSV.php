<?php

namespace Library\Tools\Import;


use Core\Model;
use Exception;
use Library\Base\MongoDB\Config;

class CSV extends Model
{
    public Config $config;
    /**
     * Processes the uploaded CSV file and returns field mappings.
     *
     * @param array $csvFile The uploaded CSV file.
     * @return array An array containing the CSV fields and file path.
     * @throws Exception If the file is not valid or an error occurs.
     */
    public function getFieldMaps(array $csvFile): array
    {
        $returnArray = [
            'csv_fields' => [],
            'allowed_fields' => $this->config::$importFields,
            'file_path' => ""
        ];
        if (!isset($csvFile['tmp_name']) || !is_uploaded_file($csvFile['tmp_name'])) {
            throw new Exception("Invalid file upload.");
        }
        $file = $csvFile['tmp_name'];
        $uniqueID = uniqid();
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/../Data/UploadedCSVs";
        $uploadDir = realpath($uploadDir);
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $uploadPath = $uploadDir . "/" . $uniqueID . '.csv';
        if (!move_uploaded_file($file, $uploadPath)) {
            throw new Exception("Failed to move uploaded file.");
        }
        $uploadPath = realpath($uploadPath);
        $returnArray['file_path'] = $uploadPath;

        try {
            $fileHandle = fopen($uploadPath, 'r');
            if ($fileHandle === false) {
                throw new Exception("Failed to open CSV file.");
            }
            $headings = fgetcsv($fileHandle);
            if ($headings === false) {
                throw new Exception("Failed to read CSV header.");
            }
            $returnArray['csv_fields'] = array_map('trim', $headings);
            fclose($fileHandle);
        } catch (Exception $e) {
            throw new Exception("Error processing CSV file: " . $e->getMessage());
        }

        return $returnArray;
    }

    /**
     * Imports data from the CSV file based on the field mapping provided.
     *
     * @param string $filePath The path to the CSV file.
     * @param array $fieldMapping The mapping of CSV fields to internal fields.
     * @return array An array of imported data.
     * @throws Exception If an error occurs during the import process.
     */
    public function getImportData(string $filePath, array $fieldMapping): array
    {
        $returnData = [];

        try {
            $fileHandle = fopen($filePath, 'r');
            if ($fileHandle === false) {
                throw new Exception("Failed to open CSV file.");
            }

            // Read the header row
            $header = fgetcsv($fileHandle);
            if ($header === false) {
                throw new Exception("Failed to read CSV header.");
            }
            $header = array_map('trim', $header);

            while (($row = fgetcsv($fileHandle)) !== false) {
                $rowData = [];
                foreach ($header as $index => $columnName) {
                    if (isset($fieldMapping[$columnName])) {
                        $fieldKey = $fieldMapping[$columnName];
                        $rowData[$fieldKey] = $row[$index] ?? null;
                    }
                }
                $returnData[] = $rowData;
            }

            fclose($fileHandle);
        } catch (Exception $e) {
            throw new Exception("Error processing CSV file: " . $e->getMessage());
        }

        return $returnData;
    }
}
