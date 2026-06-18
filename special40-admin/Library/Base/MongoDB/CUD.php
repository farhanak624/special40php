<?php

namespace Library\Base\MongoDB;


use App\ResponseCodes;
use Core\Model;
use Exception;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

class CUD extends Model
{
    public Config $config;

    /**
     * Changes the status of a document or multiple documents.
     * The ID can be either an array of IDs or a single ID.
     * The status data should be a JSON string with the following format:
     * {
     *     "status": "status_name",
     *    "status_reason": "reason for status change",
     *   "note": "additional note"
     * }
     * The nonObjectIdField is the field name used to identify the document in case the ID is not an ObjectId.
     *
     * @throws Exception
     */
    public function changeStatus(string $id, string $statusData, string $nonObjectIdField = "id"): bool
    {
        $statusData = json_decode(html_entity_decode($statusData), true);
        $status = $statusData['status'];
        $statusReason = $statusData['status_reason'] ?? "";
        $note = $statusData['note'] ?? "";
        $ids = json_decode(html_entity_decode($id), true);
        if (is_array($ids)) {
            return $this->changeStatusMultipleItems($ids, $status, $statusReason, $note, $nonObjectIdField);
        } else {
            return $this->changeStatusSingleItem($id, $status, $statusReason, $note, $nonObjectIdField);
        }
    }

    /**
     * Changes the status of a single document.
     *
     * @throws Exception
     */
    private function changeStatusSingleItem(string $id, string $status, string $statusReason = "", string $note = "", string $nonObjectIdField = "id"): bool
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);

        if (!in_array($status, array_keys($this->config::$status))) {
            throw new Exception("Invalid status", ResponseCodes::$validationError['code']);
        }

        $condition = $this->createConditionForIDField($id, $nonObjectIdField);
        $collection->updateOne(
            $condition,
            [
                '$set' => [
                    'status' => $this->config::$status[$status],
                    'status_reason' => $statusReason,
                ],
                '$push' => [
                    'status_history' => [
                        'status' => $this->config::$status[$status],
                        'note' => $note,
                        'status_reason' => $statusReason,
                        'updated_at' => MongoWrapper::getMongoDateTime(),
                        'updated_by' => $this->getCurrentUser()
                    ]
                ]
            ]
        );

        if (!MongoWrapper::objectIdValidator($id)) {
            $id = (string)$collection->findOne([$nonObjectIdField => $id])['_id'];
        }

        $note = $statusReason . " " . $note;
        (new Logger())->insert(
            section: $this->config::$sectionName,
            sectionID: $id,
            type: 'status_change',
            title: 'status changed to ' . $status,
            logData: $note,
            user: $this->getCurrentUser()
        );

        return true;
    }

    /**
     * Changes the status of multiple documents.
     *
     * @throws Exception
     */
    private function changeStatusMultipleItems(array $idArray, string $status, string $statusReason = "", string $note = "", string $nonObjectIdField = "id"): bool
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);

        $condition = $this->createConditionForIDField($idArray, $nonObjectIdField, true);

        if (empty($note)) {
            $note = "Status changed by a part of multiple status change";
        }

        $collection->updateMany(
            $condition,
            [
                '$set' => [
                    'status' => $this->config::$status[$status],
                    'status_reason' => $statusReason,
                ],
                '$push' => [
                    'status_history' => [
                        'status' => $this->config::$status[$status],
                        'note' => $note,
                        'status_reason' => $statusReason,
                        'updated_at' => MongoWrapper::getMongoDateTime(),
                        'updated_by' => $this->getCurrentUser()
                    ]
                ]
            ]
        );

        if (!MongoWrapper::objectIdValidator($idArray[0])) {
            $idArray = array_map(
                fn($id) => (string)$collection->findOne([$nonObjectIdField => $id])['_id'],
                $idArray
            );
        }

        foreach ($idArray as $id) {
            (new Logger())->insert(
                section: $this->config::$sectionName,
                sectionID: $id,
                type: 'status_change',
                title: 'status changed to ' . $status,
                logData: $note,
                user: $this->getCurrentUser()
            );
        }

        return true;
    }

    /**
     * Creates a new document.
     *
     * @throws Exception
     */
    public function create(string|array $data): string
    {
        if (is_string($data)) {
            $data = json_decode(htmlspecialchars_decode($data), true);
        }
        if (!empty($this->config::$createFields)) {
            $data = MongoWrapper::validator($data, $this->config::$createFields);
        }
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);

        $insertData = array_merge($data, [
            'created_at' => MongoWrapper::getMongoDateTime(),
            'created_by' => $this->getCurrentUser(),
            'status' => $data['status'] ?? $this->config::$status[$this->config::$defaultStatus]
        ]);

        $result = $collection->insertOne($insertData);

        (new Logger())->insert(
            section: $this->config::$sectionName,
            sectionID: $result->getInsertedId(),
            type: 'insert',
            title: 'inserted',
            logData: "",
            user: $this->getCurrentUser()
        );

        return (string)$result->getInsertedId();
    }

    /**
     * Updates an existing document.
     *
     * @throws Exception
     */
    public function update(string $id, string|array $data, string $logTitle = "update", bool $upsert = false, bool $createLog = true): bool
    {
        if (is_string($data)) {
            $data = json_decode(htmlspecialchars_decode($data), true);
        }
        if (!empty($this->config::$updateFields)) {
            $data = MongoWrapper::validator($data, $this->config::$updateFields);
        }

        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);

        $condition = $this->createConditionForIDField($id);
        $oldData = $collection->findOne($condition);
        $updateData = $this->processUpdateData($data);

        $collection->updateOne(
            $condition,
            $updateData,
            ['upsert' => $upsert]
        );



        if ($createLog) {
            if (!MongoWrapper::objectIdValidator($id)) {
                $id = (string)$oldData['_id'];
            }
            (new Logger())->insert(
                section: $this->config::$sectionName,
                sectionID: $id,
                type: 'update',
                title: $logTitle,
                logData: $this->getUpdateLog($oldData, $data),
                user: $this->getCurrentUser()
            );
        }

        return true;
    }

    /**
     * Processes update data to apply MongoDB update operators.
     */
    private function processUpdateData(array $updateData): array
    {
        $user = $this->getCurrentUser();
        $updateOperators = ['$set', '$unset', '$inc', '$mul', '$rename', '$min', '$max', '$currentDate', '$addToSet', '$pop', '$pullAll', '$push', '$pull', '$each', '$slice', '$sort', '$position', '$bit'];
        $containsUpdateOperators = array_intersect(array_keys($updateData), $updateOperators);
        if (empty($containsUpdateOperators)) {
            $updateData['last_updated_at'] = MongoWrapper::getMongoDateTime();
            if ($user !== 'system') {
                $updateData['last_updated_by'] = $user;
            }
            return ['$set' => $updateData];
        }
        $updateData['$set']['last_updated_at'] = MongoWrapper::getMongoDateTime();
        if ($user !== 'system') {
            $updateData['$set']['last_updated_by'] = $user;
        }
        return $updateData;
    }

    /**
     * Updates documents matching a condition.
     *
     * @throws Exception
     */
    public function updateByCondition(array $condition, string|array $data, string $logTitle = "update", bool $upsert = false, bool $createLog = true): bool
    {
        if (is_string($data)) {
            $data = json_decode(htmlspecialchars_decode($data), true);
        }
        if (!empty($this->config::$updateFields)) {
            MongoWrapper::validator($data, $this->config::$updateFields);
        }
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $dataFromDatabase = $collection->findOne($condition);
        $updateData = $this->processUpdateData($data);
        $collection->updateMany(
            $condition,
            $updateData,
            ['upsert' => $upsert]
        );
        if ($createLog) {
            (new Logger())->insert(
                section: $this->config::$sectionName,
                sectionID: (string)$dataFromDatabase['_id'],
                type: 'update',
                title: $logTitle,
                logData: $this->getUpdateLog($dataFromDatabase, $data),
                user: $this->getCurrentUser()
            );
        }
        return true;
    }

    /**
     * Updates a single field across a single document.
     */
    public function updateSingleDocumentCollection(string $field, mixed $value, string $valueType = 'string'): bool
    {
        if ($valueType === 'array') {
            $value = json_decode(html_entity_decode($value), true);
        }

        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $collection->updateOne(
            [],
            ['$set' => [$field => $value]],
            ['upsert' => true]
        );

        return true;
    }

    /**
     * Assigns staff members to a document.
     *
     * @throws Exception
     */
    public function assignStaff(string $id, string $data): bool
    {
        $user = $this->getCurrentUser();
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);

        $data = json_decode(htmlspecialchars_decode($data), true);
        $handlerID = $data['handler'];
        $designation = $data['designation'];
        $handler = (new \App\Models\Users\View())->getByID($handlerID)['name'] ?? "";

        $idArray = json_decode(html_entity_decode($id), true);
        if (!is_array($idArray)) {
            $idArray = [$id];
        }

        foreach ($idArray as $id) {
            $condition = $this->createConditionForIDField($id);
            $collection->updateOne($condition, ['$set' => [$designation => $handlerID]]);

            if (!MongoWrapper::objectIdValidator($id)) {
                $id = (string)$collection->findOne(['id' => $id])['_id'];
            }

            (new Logger())->insert(
                section: $this->config::$sectionName,
                sectionID: $id,
                type: 'user_assigned',
                title: "$handler assigned as $designation",
                logData: $data['note'] ?? "",
                user: $user
            );
        }

        return true;
    }

    /**
     * Permanently deletes a document.
     *
     * @throws Exception
     */
    public function deletePermanently(string $id): bool
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $condition = $this->createConditionForIDField($id);
        $collection->deleteOne($condition);
        $data = $collection->findOne($condition);
        if (!MongoWrapper::objectIdValidator($id)) {
            $id = (string)$data['_id'];
        }
        (new Logger())->insert(
            section: $this->config::$sectionName,
            sectionID: $id,
            type: 'delete',
            title: 'permanently deleted',
            logData: $data,
            user: $this->getCurrentUser()
        );
        return true;
    }

    /**
     * Gets the current user ID.
     */
    private function getCurrentUser(): string
    {
        return (new JWTWrapper())->checkUserLoginStatus() ? (new JWTWrapper())->getPayload()['id'] : 'system';
    }

    /**
     * Generates a condition array for MongoDB queries.
     */
    private function createConditionForIDField(mixed $id, string $nonObjectIdField = "id", bool $isMultiple = false): array
    {
        if (MongoWrapper::objectIdValidator($id)) {
            return ['_id' => new ObjectId($id)];
        } else if ($isMultiple) {
            return [$nonObjectIdField => ['$in' => $id]];
        }
        return [$nonObjectIdField => $id];
    }


    /**
     * Creates an update log from old and new data.
     */
    private function getUpdateLog(array $oldData, array $newData): array
    {
        $updateLog = [];
        $this->compareData($oldData, $newData, $updateLog);
        return $this->formatUpdateLog($updateLog);
    }


    private function compareData(array|null $oldData, array $newData, array &$updateLog, string $prefix = ''): void
    {
        /*$isSingleDimensional = !array_filter($newData, 'is_object');*/
        $isSingleDimensional = array_is_list($newData);
        foreach ($newData as $key => $value) {
            $oldValue = $oldData[$key] ?? null;
            $keyInReadable = ucwords(str_replace('_', ' ', $key));
            $currentKey = $prefix ? $prefix . ' -> ' . $keyInReadable : $keyInReadable;

            if (is_array($value) && !$isSingleDimensional) {
                $this->compareData($oldValue, $value, $updateLog, $currentKey);
            } elseif ($oldValue !== $value) {
                if ($isSingleDimensional) {
                    $updateLog[] = [
                        'field' => $prefix,
                        'updated_data' => $newData
                    ];
                    break;
                } else {
                    $change = $oldValue ? 'changed' : 'set';
                    $updateLog[] =[
                        'field' => $currentKey,
                        'change' => $oldValue .$change . ' to ' . $value
                    ];
                }
            }
        }
    }

    private function formatUpdateLog(array $updateLog): array
    {
        $formattedLog = [];
        foreach ($updateLog as $logEntry) {
            if (isset($logEntry['updated_data'])) {
                $formattedUpdate = "<ul>";
                foreach ($logEntry['updated_data'] as $item) {
                    if(is_array($item)){
                        $formattedUpdate .= "<li>";
                        foreach ($item as $key => $value) {
                            if(is_array($value)){
                                $value = json_encode($value);
                            }
                            $formattedUpdate .= "$key: $value, ";
                        }
                        $formattedUpdate .= "</li>";
                    } else{
                        $formattedUpdate .= "<li>$item</li>";
                    }
                    /*$formattedUpdate .= "<li>$item</li>";*/
                }
                $formattedUpdate .= "</ul>";
                $formattedLog[] = "{$logEntry['field']}:: was updated to: " . $formattedUpdate;
            } else{
                $changeArray = explode(' to ', $logEntry['change']);
                if (count($changeArray) > 1) {
                    $formattedLog[] = "{$logEntry['field']}:: was changed from {$changeArray[0]} to {$changeArray[1]}.";
                } else {
                    $formattedLog[] = "{$logEntry['field']}:: was set to {$changeArray[1]}.";
                }
            }
        }
        return $formattedLog;
    }

    public function increment(string $id, string $field, $quantity):bool{
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $condition = $this->createConditionForIDField($id);
        $collection->updateOne(
            $condition,
            ['$inc' => [$field => $quantity]]
        );
        return true;
    }

    public function decrement(string $id, string $field, $quantity):bool{
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->config::$collectionName);
        $condition = $this->createConditionForIDField($id);
        $collection->updateOne(
            $condition,
            ['$inc' => [$field => -$quantity]]
        );
        return true;
    }
}
