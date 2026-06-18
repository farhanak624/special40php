<?php

namespace Library\Base\MongoDB;

use DateTime;
use Exception;
use Library\Tools\Debug;
use MongoDB\BSON\ObjectId;
use MongoDB\BSON\UTCDateTime;

class Filter
{
    public Config $config;

    /**
     * Filter constructor.
     *
     * @param Config $config Configuration instance.
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Processes period data and returns a date range filter.
     *
     * @param string $periodValue Period type (e.g., 'today', 'current_week').
     * @param bool $utcDateTime Whether to convert dates to UTCDateTime.
     * @return array Date range filter.
     */
    private static function processPeriodData(string $periodValue, bool $utcDateTime): array
    {
        $date = new DateTime();
        $startDate = '';
        $endDate = '';

        switch ($periodValue) {
            case "today":
                $date->setTime(0, 0, 0);
                $startDate = $date->format('Y-m-d H:i:s');
                $date->setTime(23, 59, 59);
                $endDate = $date->format('Y-m-d H:i:s');
                break;
            case "yesterday":
                $date->setTime(0, 0, 0);
                $startDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' -1 day'));
                $date->setTime(23, 59, 59);
                $endDate = $date->format('Y-m-d H:i:s');
                break;
            case "current_week":
                $date->setISODate($date->format('o'), $date->format('W'), 0)->setTime(0, 0, 0);
                $startDate = $date->format('Y-m-d H:i:s');
                $date->modify('+6 days')->setTime(23, 59, 59);
                $endDate = $date->format('Y-m-d H:i:s');
                break;
            case "previous_week":
                $date->modify('-1 week')->setISODate($date->format('o'), $date->format('W'), 0)->setTime(0, 0, 0);
                $startDate = $date->format('Y-m-d H:i:s');
                $date->modify('+6 days')->setTime(23, 59, 59);
                $endDate = $date->format('Y-m-d H:i:s');
                break;
            case "current_month":
                $date->setTime(0, 0, 0);
                $date->modify('first day of this month');
                $startDate = $date->format('Y-m-d H:i:s');
                $date->setTime(23, 59, 59);
                $date->modify('last day of this month');
                $endDate = $date->format('Y-m-d H:i:s');
                break;
            case "previous_month":
                $date->modify('first day of -1 month')->setTime(0, 0, 0);
                $startDate = $date->format('Y-m-d H:i:s');
                $endDate = $date->modify('+1 month')->format('Y-m-d H:i:s');
                break;
            case "previous_3_months":
                $date->setTime(0, 0, 0);
                $date->modify('first day of -3 month');
                $startDate = $date->format('Y-m-d H:i:s');
                $endDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' +3 month'));
                break;
            case "previous_6_months":
                $date->setTime(0, 0, 0);
                $date->modify('first day of -6 month');
                $startDate = $date->format('Y-m-d H:i:s');
                $endDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' +6 month'));
                break;
            case "current_year":
                $date->setTime(0, 0, 0);
                $date->modify('first day of January this year');
                $startDate = $date->format('Y-m-d H:i:s');
                $endDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' +1 year'));
                break;
            case "previous_year":
                $date->setTime(0, 0, 0);
                $date->modify('first day of January last year');
                $startDate = $date->format('Y-m-d H:i:s');
                $endDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' +1 year'));
                break;
            case "current_financial_year":
                $month = date('m');
                if ($month < 4) {
                    $date->setTime(0, 0, 0);
                    $date->modify('first day of April last year');
                    $startDate = $date->format('Y-m-d H:i:s');
                    $endDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' +1 year'));
                } else {
                    $date->setTime(0, 0, 0);
                    $date->modify('first day of April this year');
                    $startDate = $date->format('Y-m-d H:i:s');
                    $endDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' +1 year'));
                }
                break;
            case "previous_financial_year":
                $month = date('m');
                if ($month < 4) {
                    $date->setTime(0, 0, 0);
                    $date->modify('first day of April')->modify('-2 years');
                    $startDate = $date->format('Y-m-d H:i:s');
                    $endDate = date('Y-m-d H:i:s', strtotime('-1 year', strtotime($startDate)));
                } else {
                    $date->setTime(0, 0, 0);
                    $date->modify('first day of April last year');
                    $startDate = $date->format('Y-m-d H:i:s');
                    $endDate = date('Y-m-d H:i:s', strtotime($date->format('Y-m-d H:i:s') . ' +1 year'));
                }
                break;
            default:
                break;
        }

        if ($utcDateTime && $startDate !== "" && $endDate !== "") {
            $startDate = new UTCDateTime(strtotime($startDate) * 1000);
            $endDate = new UTCDateTime(strtotime($endDate) * 1000);
        }

        return [
            '$gte' => $startDate,
            '$lte' => $endDate
        ];
    }

    /**
     * Processes a date filter and returns a MongoDB-compatible date range filter.
     *
     * @param string $dateValue Date filter value.
     * @param bool $utcDateTime Whether to convert dates to UTCDateTime.
     * @return array Date range filter.
     * @throws Exception
     */
    private static function processDateFilter(string $dateValue, bool $utcDateTime = true): array
    {
        $result = Filter::processPeriodData($dateValue, $utcDateTime);

        if (empty($result['$gte']) && empty($result['$lte'])) {
            $dates = explode(" - ", $dateValue);
            $startDate = trim($dates[0]);
            $endDate = trim($dates[1]);

            if ($utcDateTime) {
                $startDate = new UTCDateTime(strtotime($startDate) * 1000);
                $endDate = new UTCDateTime(strtotime($endDate . " +1 day") * 1000);
            } else {
                $startDate = new DateTime($startDate);
                $endDate = new DateTime($endDate . " +1 day");
            }

            $result = [
                '$gte' => $startDate,
                '$lte' => $endDate
            ];
        }

        return $result;
    }

    /**
     * Processes filter requests and constructs a MongoDB filter.
     *
     * @param string $filter Base64-encoded JSON string with filter criteria.
     * @return array MongoDB filter.
     * @throws Exception
     */
    public function processFilterRequests(string $filter, bool $setDefaultStatusFilter=true): array
    {

        $filter = View::processFilterAndSearchString($filter);

        foreach ($filter as $key => $value) {
            $filterField = $this->config::$filterFields[$key] ?? null;
            if ($filterField === null) {
                continue;
            }
            switch ($filterField['type']) {
                case 'object_id':
                    $filter[$key] = new ObjectId($value);
                    break;
                case 'date':
                    $urcDateTime = $this->config::$filterFields[$key]['utc'] ?? true;
                    $filter[$key] = Filter::processDateFilter($value, $urcDateTime);
                    break;
                case 'status':

                    if($value == 'all'){
                        $setDefaultStatusFilter = false;
                        unset($filter[$key]);
                        break;
                    }

                    $statusValue = $this->config::$status[$value] ?? null;
                    /*Debug::dumpAndDie($this->config::$statusGroups[$value]);*/
                    /*Debug::dumpAndDie($value);*/
                    if($statusValue === null && isset($this->config::$statusGroups[$value])){

                        $statusArray = $this->config::$statusGroups[$value];
                        $tempStatusArray = [];
                        foreach ($statusArray as $status) {
                            $tempStatusArray[] = $this->config::$status[$status];
                        }
                        $statusValue = [
                            '$in' => $tempStatusArray
                        ];
                    }


                    if($statusValue !== null){
                        /*Debug::dumpAndDie($value);*/
                        $filter[$key] = $statusValue;
                    }

                    break;
                case 'array':
                    $filter[$key] = ['$in' => $value];
                    break;
                case 'number':
                    $filter[$key] = (float)$value;
                    break;
                case 'range':
                    $value = explode(',', $value);
                    if (count($value) !== 2) {
                        break;
                    }
                    $value = array_map(fn($val) => (float)$val, $value);
                    $filter[$key] = [
                        '$gte' => $value[0],
                        '$lte' => $value[1]
                    ];
                    break;
                case 'multiple_fields':
                    $filter[$key] = [
                        '$or' => array_map(fn($field) => [$field => $value], $filterField['fields'])
                    ];
                    break;
            }
        }

        if(!isset($filter['status']) && $setDefaultStatusFilter){
            $filter['status'] = [
                '$gte' => $this->config::$status[$this->config::$defaultViewStatus]
            ];
        }



        return $filter;
    }
}
