<?php

namespace App\Models\Leads;


use Library\Databases\MongoDB\Wrapper;
use Library\Tools\Debug;
use MongoDB\BSON\UTCDateTime;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }

    public function getAllCommonLeads(string $filter = "{}", string $search = '{}', string $sort = '{}', string $limit = "1000", string $page = '1', array $projection = []): array
    {
        $filter = \Library\Base\MongoDB\View::processFilterAndSearchString($filter);
        if (empty($filter['source'])) {
            $filter['origin.secondary'] = [
                '$nin' => [
                    'free_webinar_afm_gulf_july_2025',
                    'free_webinar_afm_gulf_16_september_2025',
                    'free_webinar_afm_india_august_2025',
                    'college_visit',
                    /*'gst_workshop',
                    'gst_workshop_form'*/
                ]
            ];
        } else {
            $filter['origin.secondary'] = $filter['source'];
            unset($filter['source']);
        }
        if (isset($filter['handler']) && $filter['handler'] == "unassigned") {
            $filter['handler'] = null;
        }

        if(empty($filter['status'])){
            $filter['status_reason'] = [
                '$ne' => 'duplicate'
            ];
            $filter['status'] = 'common_leads';
        }

//       print_r($filter);exit();
        $filter= \Library\Base\MongoDB\View::createFilterAndSearchString($filter);
        return parent::getAll($filter, $search, $sort, $limit, $page, $projection);
    }

    public function getAll(string $filter = "{}", string $search = '{}', string $sort = '{}', string $limit = "1000", string $page = '1', array $projection = []): array
    {
        $filter = \Library\Base\MongoDB\View::processFilterAndSearchString($filter);
        if (empty($filter['source'])) {
            $filter['origin.secondary'] = [
                '$nin' => [
                    'free_webinar_afm_gulf_july_2025',
                    'free_webinar_afm_gulf_16_september_2025',
                    'free_webinar_afm_india_august_2025',
                    'college_visit',
                    /*'gst_workshop',
                    'gst_workshop_form'*/ 
                ]
            ];
        } else {
            $filter['origin.secondary'] = $filter['source'];
            unset($filter['source']);
        }
        if (isset($filter['handler']) && $filter['handler'] == "unassigned") {
            $filter['handler'] = null;
        }

        if(empty($filter['status'])){
            $filter['status_reason'] = [
                '$ne' => 'duplicate'
            ];
           /* $filter['status'] = 'common_leads';*/
        }

//       print_r($filter);exit();
        $filter= \Library\Base\MongoDB\View::createFilterAndSearchString($filter);
        return parent::getAll($filter, $search, $sort, $limit, $page, $projection);
    }


    public function getCountsByStatus(): array
    {
        $pipeline = [
            [
                '$group' => [
                    '_id' => '$status',
                    'count' => [
                        '$sum' => 1
                    ]
                ]
            ]
        ];
        $data = parent::aggregate($pipeline);
        $result = [];
        $statusArray = array_flip(Config::$status);
        $total = 0;
        foreach ($data as $item) {
            $status = $statusArray[$item['_id']];
            $result[$status] = $item['count'];
            $total += $item['count'];
        }
        $result['total'] = $total;
        foreach (Config::$status as $key => $value) {
            if (!isset($result[$key])) {
                $result[$key] = 0;
            }
        }
        return $result;
    }

    public function leadConversionReport(): array
    {
        $endDate = $_COOKIE['lead_conversion_report_to'] ??  date('Y-m-d');
        $startDate = $_COOKIE['lead_conversion_report_from'] ??  date('Y-m-01');

        $startDateUTC = Wrapper::getMongoDateTimeFromString($startDate . " 00:00:00");
        $endDateUTC = Wrapper::getMongoDateTimeFromString($endDate. " 23:59:59");
        $pipeline = [
            [
                '$match' => [
                    'created_at' => [
                        '$gte' => $startDateUTC,
                        '$lte' => $endDateUTC
                    ],
                    'handler' => ['$exists' => true, '$ne' => null],
                    'course' => ['$exists' => true, '$ne' => null, '$in' => ['afm_india', 'afm_gulf_online']],
                ]
            ],
            [
                '$group' => [
                    '_id' => [
                        'handler' => '$handler',
                        'course' => '$course'
                    ],
                    'total_leads' => ['$sum' => 1],
                    'conversions' => [
                        '$sum' => [
                            '$cond' => [
                                ['$eq' => ['$status', 5]],
                                1,
                                0
                            ]
                        ]
                    ]
                ]
            ],
            [
                '$addFields' => [
                    'conversion_rate' => [
                        '$multiply' => [
                            ['$divide' => ['$conversions', '$total_leads']],
                            100
                        ]
                    ]
                ]
            ],
           [
                '$group' => [
                    '_id' => '$_id.handler',
                    'courses' => [
                        '$push' => [
                            'course' => '$_id.course',
                            'total_leads' => '$total_leads',
                            'conversions' => '$conversions',
                            'conversion_rate' => '$conversion_rate'
                        ]
                    ]
                ]
            ],
            [
                '$sort' => ['_id' => 1]
            ]
        ];
        $results = parent::aggregate($pipeline);
        $report = [
            'period' => [
                'from' => $startDate,
                'to' => $endDate
            ],
            'handlers' => [],
            'totals' => [
                'afm_india' => ['leads' => 0, 'conversions' => 0],
                'afm_gulf_online' => ['leads' => 0, 'conversions' => 0]
            ]
        ];
        foreach ($results as $handler) {
            $handlerData = [
                'handler' => $handler['_id'],
                 'afm_india' => ['leads' => 0, 'conversions' => 0, 'rate' => 0],
                 'afm_gulf_online' => ['leads' => 0, 'conversions' => 0, 'rate' => 0]
            ];

            foreach ($handler['courses'] as $courseData) {
                $courseName = $courseData['course'];
                $handlerData[$courseName] = [
                    'leads' => $courseData['total_leads'],
                    'conversions' => $courseData['conversions'],
                    'rate' => round($courseData['conversion_rate'])
                ];
                $report['totals'][$courseName]['leads'] += $courseData['total_leads'];
                $report['totals'][$courseName]['conversions'] += $courseData['conversions'];
            }

            $report['handlers'][] = $handlerData;
        }
        foreach ($report['totals'] as $course => &$total) {
            $total['rate'] = $total['leads'] > 0 ?
                round(($total['conversions'] / $total['leads']) * 100) : 0;
        }

        return $report;
    }


}