<?php

namespace Library\Tools\Import;

use Core\Model;
use Exception;
use Library\Base\MongoDB\Config;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Excel extends Model
{
    public Config $config;

    /**
     * Processes and returns the field mappings from the provided Excel file.
     *
     * @param array $excelFile The uploaded Excel file details.
     * @return array An array containing Excel fields, allowed fields, and file path.
     * @throws Exception If file upload is invalid or processing fails.
     */
    public function getFieldMaps(array $excelFile): array
    {
        $returnArray = [
            'excel_fields' => [],
            'allowed_fields' => $this->config::$importFields,
            'file_path' => ""
        ];

        if (!isset($excelFile['tmp_name']) || !is_uploaded_file($excelFile['tmp_name'])) {
            throw new Exception("Invalid file upload.");
        }

        $file = $excelFile['tmp_name'];
        $uniqueID = uniqid();
        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . "/../Data/UploadedExcels";
        $uploadDir = realpath($uploadDir) ?: mkdir($uploadDir, 0777, true);
        $uploadPath = $uploadDir . "/" . $uniqueID . '.xlsx';

        if (!move_uploaded_file($file, $uploadPath)) {
            throw new Exception("Failed to move uploaded file.");
        }

        $uploadPath = realpath($uploadPath);
        $returnArray['file_path'] = $uploadPath;

        try {
            $reader = IOFactory::createReaderForFile($uploadPath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($uploadPath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestColumn = $worksheet->getHighestColumn();
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

            $headings = [];
            for ($col = 1; $col <= $highestColumnIndex; $col++) {
                $columnName = $worksheet->getCellByColumnAndRow($col, 1)->getValue();
                if ($columnName !== null) {
                    $headings[] = trim($columnName);
                }
            }

            $returnArray['excel_fields'] = $headings;
        } catch (SpreadsheetException $e) {
            throw new Exception("Error processing Excel file: " . $e->getMessage());
        }

        return $returnArray;
    }

    /**
     * Retrieves and processes data from the Excel file based on field mappings.
     *
     * @param string $filePath The path to the Excel file.
     * @param array $fieldMapping Field mappings to transform Excel columns to desired keys.
     * @return array An array of processed data from the Excel file.
     * @throws Exception If data processing fails.
     */
    public function getImportData(string $filePath, array $fieldMapping): array
    {
        $returnData = [];

        try {
            $reader = IOFactory::createReaderForFile($filePath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($filePath);
            $worksheet = $spreadsheet->getActiveSheet();
            $highestRow = $worksheet->getHighestRow();
            $highestColumn = $worksheet->getHighestColumn();
            $highestColumnIndex = Coordinate::columnIndexFromString($highestColumn);

            for ($row = 2; $row <= $highestRow; $row++) {
                $rowData = [];
                $isEmptyRow = true;

                for ($col = 1; $col <= $highestColumnIndex; $col++) {
                    $cellValue = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
                    if ($cellValue !== null && $cellValue !== '') {
                        $isEmptyRow = false;
                        break;
                    }
                }

                if (!$isEmptyRow) {
                    for ($col = 1; $col <= $highestColumnIndex; $col++) {
                        $columnHeading = $worksheet->getCellByColumnAndRow($col, 1)->getValue();
                        if ($columnHeading !== null) {
                            $columnHeading = trim($columnHeading);
                            if (isset($fieldMapping[$columnHeading])) {
                                $value = $worksheet->getCellByColumnAndRow($col, $row)->getValue();
                                $fieldKey = $fieldMapping[$columnHeading];
                                $rowData[$fieldKey] = $value;
                            }
                        }
                    }
                    $returnData[] = $rowData;
                }
            }
        } catch (SpreadsheetException $e) {
            throw new Exception("Error processing Excel file: " . $e->getMessage());
        }

        return $returnData;
    }
}
