<?php


namespace Library\Base\MongoDB;

use Exception;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;
use MongoDB\BSON\ObjectId;

class View
{
    /**
     * @var Config Configuration instance.
     */
    public Config $config;

    /**
     * View constructor.
     *
     * @param Config $config Configuration instance.
     */
    public function __construct(Config $config)
    {
        $this->config = $config;
    }

    /**
     * Processes sort request and returns sorting criteria.
     *
     * @param string $sort Base64-encoded JSON string with sort field and order.
     * @return array Sorting criteria in MongoDB format.
     */
    public function processSortRequests(string $sort): array
    {
        $sortData = json_decode(base64_decode(htmlspecialchars_decode($sort)), true) ?? [];
        $field = $sortData['field'] ?? $this->config::$defaultSortField;
        $order = $sortData['order'] ?? $this->config::$defaultSortOrder;

        if (!in_array($field, $this->config::$sortFields)) {
            $field = $this->config::$defaultSortField;
        }

        if (!in_array($order, ['asc', 'desc'])) {
            $order = $this->config::$defaultSortOrder;
        }

        return [$field => $order === 'asc' ? 1 : -1];
    }

    /**
     * Processes page request and returns the page number.
     *
     * @param string $page Page number as string.
     * @return int Page number, defaulting to 1 if invalid.
     */
    private function processPageRequest(string $page): int
    {
        return is_numeric($page) && $page > 0 ? (int)$page : 1;
    }

    /**
     * Retrieves all documents with optional filters, sorting, and pagination.
     *
     * @param string $filter Base64-encoded JSON string with filter criteria.
     * @param string $search Base64-encoded JSON string with search criteria.
     * @param string $sort Base64-encoded JSON string with sort criteria.
     * @param string $limit Limit of documents to retrieve or 'all' for no limit.
     * @param string $page Page number.
     * @param array $projection Fields to include or exclude in the result.
     * @return array Array containing documents, count, limit, current page, and status lists.
     * @throws Exception If any error occurs during data retrieval.
     */
    public function getAll(
        string $filter = "{}",
        string $search = '{}',
        string $sort = '{}',
        string $limit = "1000",
        string $page = '1',
        array  $projection = []
    ): array
    {
        $limit = $limit !== "all" ? max((int)$limit, $this->config::$defaultLimit) : $this->config::$defaultLimit;
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $filter = (new Filter($this->config))->processFilterRequests($filter);
        $search = (new Search($this->config))->processSearchRequests($search);
        $sort = $this->processSortRequests($sort);
        $page = $this->processPageRequest($page);

        $condition = array_merge($filter, $search);
        $baseCondition = [['$match' => MongoWrapper::processConditionForMatchStage($condition)]];
        $countCondition = array_merge($baseCondition, [['$count' => 'count']]);
        $count = iterator_to_array($collection->aggregate($countCondition))[0]['count'] ?? 0;

        $conditionForResult = array_merge(
            $baseCondition,
            [['$sort' => $sort]],
            $limit !== "all" ? [['$skip' => $limit * ($page - 1)], ['$limit' => $limit]] : []
        );

        if (!empty($projection)) {
            $projection += ['created_at' => 1, 'status' => 1];
            $conditionForResult[] = ['$project' => $projection];
        }

        $queryResult = iterator_to_array($collection->aggregate($conditionForResult));
        $processedQueryResult = array_map(function ($data) {
            /*$data["_id"] = (string)$data["_id"];
            if (isset($data['created_at'])) {
                $data['created_at'] = MongoWrapper::getFormattedDate($data['created_at']);
            }
            if (isset($data['updated_at'])) {
                $data['updated_at'] = MongoWrapper::getFormattedDate($data['updated_at']);
            }
            $data['status_text'] = array_flip($this->config::$status)[$data['status']] ?? '';
            return $data;*/
            return $this->formatResultData($data);
        }, $queryResult);

        return [
            'data' => $processedQueryResult,
            'count' => $count,
            'limit' => $limit,
            'currentPage' => $page,
            'statusList' => $this->config::$status,
            'statusReasons' => $this->config::$statusReasons
        ];
    }

    /**
     * Retrieves all documents with optional filters, sorting, and pagination.
     * @param array $condition
     * @param array $projection
     * @param array $options
     * @return array
     * @throws Exception
     */
    public function getByCondition(array $condition, array $projection = [], array $options = []): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        if(!empty($projection)){
            $options['projection'] = $projection;
        }
        $data = $collection->find($condition, $options);
        $result = [];
        foreach ($data as $item) {
            $result[] = $this->formatResultData($item);
        }
        return $result;
    }


    /**
     * Retrieves a document by its ID.
     *
     * @param string $id Document ID.
     * @param array $projection Fields to include or exclude in the result.
     * @param array $options Additional query options.
     * @return array Document data.
     * @throws Exception If the document cannot be found.
     */
    public function getByID(string $id, array $projection = [], array $options = []): array
    {
        $condition = MongoWrapper::objectIdValidator($id) ? ['_id' => new ObjectId($id)] : ['id' => $id];
        return $this->getOneByCondition($condition, $projection, $options);
    }

    /**
     * Retrieves a document by a field value.
     *
     * @param string $field Field name.
     * @param mixed $value Field value or array of values.
     * @param array $projection Fields to include or exclude in the result.
     * @param array $options Additional query options.
     * @return array Document data.
     * @throws Exception If the document cannot be found.
     */
    public function getOneByField(string $field, mixed $value, array $projection = [], array $options = []): array
    {
        $condition = is_array($value) ? [$field => ['$in' => $value]] : [$field => $value];
        return $this->getOneByCondition($condition, $projection, $options);
    }

    /**
     * Retrieves a single document based on a condition.
     *
     * @param array $condition Query condition.
     * @param array $projection Fields to include or exclude in the result.
     * @param array $options Additional query options.
     * @return array Document data.
     * @throws Exception
     */
    public function getOneByCondition(array $condition, array $projection = [], array $options = []): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        if(!empty($projection)){
            $options['projection'] = $projection;
        }
        $data = $collection->findOne($condition, $options);
        return $this->formatResultData($data);
    }

    /**
     * Retrieves data from a single-document collection.
     *
     * @return array Document data or an empty array if no data found.
     */
    public function getDataFromSingleDocumentCollection(): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $data = $collection->findOne([], ['sort' => ['_id' => 1], 'limit' => 1]);
        return $data ?? [];
    }

    /**
     * Retrieves distinct values for a field with optional conditions.
     *
     * @param string $field Field name.
     * @param array $condition Query condition.
     * @param array $options Additional query options.
     * @return array Distinct values or an empty array if no values found.
     */
    public function distinct(string $field, array $condition = [], array $options = []): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $data = $collection->distinct($field, $condition, $options);
        return $data ?? [];
    }

    /**
     * Counts documents matching a condition.
     *
     * @param array $condition Query condition.
     * @return int Count of documents.
     */
    public function count(array $condition = []): int
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        return $collection->countDocuments($condition);
    }

    /**
     * Performs an aggregation operation with optional filter and search.
     *
     * @param array $pipeline Aggregation pipeline.
     * @param string $filter Base64-encoded JSON string with filter criteria.
     * @param string $search Base64-encoded JSON string with search criteria.
     * @return array Aggregation result.
     * @throws Exception If any error occurs during aggregation.
     */
    public function aggregate(array $pipeline, string $filter = "{}", string $search = "{}"): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $filter = (new Filter($this->config))->processFilterRequests($filter);
        $search = (new Search($this->config))->processSearchRequests($search);
        $condition = array_merge($filter, $search);
        $condition = MongoWrapper::processConditionForMatchStage($condition);
        $matchInsidePipeline = [];
        foreach ($pipeline as $index => $stage) {
            if (!empty($stage['$match'])) {
                $matchInsidePipeline = $stage['$match'];
                unset($pipeline[$index]);
                break;
            }
        }
        $newMatch = array_merge($condition, $matchInsidePipeline);
        /* Add match to the beginning of the pipeline */
        array_unshift($pipeline, ['$match' => $newMatch]);
        return iterator_to_array($collection->aggregate($pipeline));
    }

    /**
     * Decodes and processes a filter and search string.
     *
     * @param string $filter Base64-encoded JSON string with filter criteria.
     * @return array Processed filter and search criteria.
     */
    public static function processFilterAndSearchString(string $filter): array
    {
        return json_decode(base64_decode(htmlspecialchars_decode($filter)), true) ?? [];
    }

    /**
     * Encodes filter criteria into a Base64-encoded JSON string.
     *
     * @param mixed $filter Filter criteria.
     * @return string Base64-encoded JSON string.
     */
    public static function createFilterAndSearchString(mixed $filter): string
    {
        return base64_encode(json_encode($filter));
    }

    /**
     * @param array $data
     * @return array|null
     * @throws Exception
     */
    public function formatResultData(array|null $data): array|null
    {
        if(empty($data)){
            return [];
        }
        if (isset($data['_id'])) {
            $data['_id'] = (string)$data['_id'];
        }
        if (isset($data['created_at'])) {
            $data['created_at'] = MongoWrapper::getFormattedDate($data['created_at']);
        }
        if (isset($data['updated_at'])) {
            $data['updated_at'] = MongoWrapper::getFormattedDate($data['updated_at']);
        }
        if (isset($data['status'])) {
            $data['status_text'] = array_flip($this->config::$status)[$data['status']] ?? '';
        }
        return $data;
    }
}
