<?php

namespace Library\Databases\MongoDB;

use App\Configs\Database\MongoDB;
use App\Configs\Project;
use DateTimeZone;
use Library\Tools\Debug;
use Library\Tools\Validator;
use App\ResponseCodes;
use DateTime;
use Exception;
use MongoDB\BSON\ObjectID;
use MongoDB\BSON\UTCDateTime;
use MongoDB\Client;
use MongoDB\Collection;
use MongoDB\Database;

class Wrapper
{
    private static ?Wrapper $instance = null;
    private Database $db;

    /**
     * Wrapper constructor.
     * Initializes a MongoDB connection based on configuration settings.
     */
    /*public function __construct()
    {
        $configs = (new MongoDB())->getConnection();
        $client = new Client($configs['url'], [], ["typeMap" => ['root' => 'array', 'document' => 'array']]);
        $this->db = $client->{$configs['db']};
    }*/
    private function __construct()
    {
        $configs = (new MongoDB())->getConnection();

        $client = new Client(
            $configs['url'],
            [],
            ["typeMap" => ['root' => 'array', 'document' => 'array']]
        );

        $this->db = $client->{$configs['db']};
    }

    public static function getInstance(): Wrapper
    {
        if (self::$instance === null) {
            self::$instance = new Wrapper();
        }
        return self::$instance;
    }

    /**
     * Get the MongoDB collection object.
     *
     * @param string $collectionName The name of the collection.
     * @return Collection The MongoDB collection object.
     */
    public function getCollection(string $collectionName): Collection
    {
        return $this->db->{$collectionName};
    }

    /**
     * Get the current MongoDB UTCDateTime.
     *
     * @return UTCDateTime The current date and time in MongoDB UTCDateTime format.
     */
    public static function getMongoDateTime(): UTCDateTime
    {
        return new UTCDateTime(time() * 1000);
    }

    /**
     * Convert a string date to MongoDB UTCDateTime.
     *
     * @param string $date The date string to convert.
     * @return UTCDateTime The MongoDB UTCDateTime object.
     */
    public static function getMongoDateTimeFromString(string $date): UTCDateTime
    {
        return new UTCDateTime(strtotime($date) * 1000);
    }

    /**
     * Format a MongoDB date or timestamp into a human-readable string.
     *
     * @param mixed $date The date to format (can be an integer timestamp or MongoDB date object).
     * @param string $format The date format string (default: 'd M y, H:i').
     * @return string The formatted date string.
     * @throws Exception If the date format is invalid.
     */
    public static function getFormattedDate(mixed $date, string $format = 'd M y, H:i'): string
    {
        if (is_int($date)) {
            $dateTime = new DateTime();
            $dateTime->setTimestamp($date);
        } elseif ($date instanceof UTCDateTime) {
            $dateTime = $date->toDateTime()->setTimezone(new DateTimeZone(Project::$timeZone));
        } else {
            $timestamp = strtotime((string)$date);
            $dateTime = new DateTime();
            $dateTime->setTimestamp($timestamp);
        }
        return $dateTime->format($format);
    }

    /**
     * Validate if the given ID is a valid MongoDB ObjectID.
     *
     * @param mixed $id The ID to validate.
     * @return bool True if the ID is valid, false otherwise.
     */
    public static function objectIdValidator(mixed $id): bool
    {
        return $id instanceof ObjectID || preg_match('/^[a-f\d]{24}$/i', $id);
    }

    /**
     * Validates and formats a data array against a specified validation schema.
     *
     * @param array $dataArray The data array to validate.
     * @param array $validationArray The validation schema array.
     * @return array The validated and formatted data array.
     * @throws Exception If validation fails.
     */
    public static function validator(array $dataArray, array $validationArray): array
    {

        $variableConditionArray = [];
        $operators = ['$set', '$unset', '$inc', '$mul', '$rename', '$min', '$max', '$currentDate', '$addToSet', '$pop', '$pullAll', '$push', '$pull', '$each', '$slice', '$sort', '$position', '$bit'];
        $tempArray = [];

        // Check for MongoDB operators in the data array.
        foreach ($operators as $operator) {
            if (array_key_exists($operator, $dataArray)) {
                $tempData = $dataArray[$operator];
                $keys = array_keys($tempData);
                foreach ($keys as $key) {
                    $tempArray[$key] = $tempData[$key];
                }
            }
        }

        /*Debug::dumbAndDie($tempArray);*/
        /*Debug::dumb($validationArray);*/
        // Determine whether to validate operator-based or regular data.
        $dataArrayToValidate = $tempArray ?: $dataArray;

        // Validate each item in the data array.
        foreach ($dataArrayToValidate as $varName => $data) {

            if (str_contains($varName, ".")) {
                $varName = explode(".", $varName)[0];
            }

            if (!isset($validationArray[$varName])) {
                throw new Exception('Invalid data: ' . $varName, ResponseCodes::$validationError['code']);
            }

            $condition = $validationArray[$varName];
            $variableConditionArray[] = [
                'name' => $varName,
                'condition' => $condition,
                'value' => $data
            ];
        }
        (new Validator())->validate($variableConditionArray);

        return static::formatData($dataArray, $validationArray);
    }

    /**
     * Formats data types in an array according to a specified schema.
     *
     * @param array $uploadData The data array to format.
     * @param array $conditionArray The schema to apply.
     * @return array The formatted data array.
     */
    private static function formatData(array $uploadData, array $conditionArray): array
    {
        $returnArray = [];

        foreach ($conditionArray as $key => $type) {
            if (isset($uploadData[$key])) {
                $value = match ($type) {
                    'int' => (int)$uploadData[$key],
                    'float' => (float)$uploadData[$key],
                    'bool' => (bool)$uploadData[$key],
                    'array' => (array)$uploadData[$key],
                    default => $uploadData[$key]
                };
                $returnArray[$key] = $value;
            }
        }

        return $returnArray;
    }

    /**
     * Processes conditions for MongoDB match stages in aggregation pipelines.
     *
     * @param array $conditionArray The conditions to process.
     * @return array The formatted condition array for MongoDB.
     */
    public static function processConditionForMatchStage(array $conditionArray): array
    {
        return sizeof($conditionArray) > 1
            ? ['$and' => array_map(fn($key, $value) => [$key => $value], array_keys($conditionArray), $conditionArray)]
            : $conditionArray;
    }
}
