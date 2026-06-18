<?php

namespace Library\Base\MongoDB;

use MongoDB\BSON\ObjectId;
use MongoDB\BSON\Regex;

class Search
{
    public Config $config;

    /**
     * Search constructor.
     *
     * @param Config $config Configuration instance.
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Processes search requests and constructs a MongoDB search query.
     *
     * @param string $search Base64-encoded JSON string with search criteria.
     * @return array MongoDB search query.
     */
    public function processSearchRequests(string $search): array
    {
        $searchQuery = [];
        $search = View::processFilterAndSearchString($search);

        foreach ($search as $key => $value) {
            $searchField = $this->config::$searchFields[$key] ?? null;
            /*Debug::dumbAndDie($searchField);*/
            if ($searchField === null) {
                continue;
            }
            switch ($searchField['type']) {
                case 'array':
                    $searchQuery[$key] = ['$in' => $value];
                    break;
                case 'number':
                    $searchQuery[$key] = (float)$value;
                    break;
                case 'multiple_fields':
                    $searchQuery['$or'] = array_map(fn($field) => [$field => $value], $searchField['fields']);
                    break;
                case 'object_id':
                    $searchQuery[$key] = new ObjectId($value);
                    break;
                case 'range':
                    $value = explode(',', $value);
                    if (count($value) !== 2) {
                        break;
                    }
                    $value = array_map(fn($val) => (float)$val, $value);
                    $searchQuery[$key] = [
                        '$gte' => $value[0],
                        '$lte' => $value[1]
                    ];
                    break;
                default:
                    $like = $searchField['like'] ?? false;
                    if($like){
                        $value = new Regex($value, 'i');
                    }
                    $searchQuery[$key] = $value;
                    break;
            }
        }

        return $searchQuery;
    }
}
