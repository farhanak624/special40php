<?php

namespace Library\Base\MongoDB;

use DateTime;
use Exception;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

class Followups
{
    /**
     * Status codes for communication logs.
     *
     * - 'done': 2
     * - 'pending': 1
     * - 'cancelled': 0
     * - 'deleted': -1
     *
     * @var array
     */
    private static array $status = [
        'done' => 2,
        'pending' => 1,
        'cancelled' => 0,
        'deleted' => -1,
    ];

    /**
     * Processes and validates communication data.
     *
     * @param array $communicationData Data to be processed and validated.
     * @return array Processed data.
     * @throws Exception If validation fails.
     */
    private function processFollowupData(array $followupData): array
    {
        MongoWrapper::validator($followupData, [
            'note' => 'string',
            'mode' => 'string',
            'id' => 'string',
            'section' => 'string',
            'section_id' => 'string',
            'on' => 'string',
            'reminder' => 'bool'
        ]);
        return $followupData;
    }

    /**
     * Inserts a new followup log into the database.
     *
     * @param string $logData JSON-encoded data for the new followup log.
     * @return bool True if insertion was successful.
     * @throws Exception If data processing fails.
     */
    public function insert(string $logData): bool
    {
        $logData = json_decode(html_entity_decode($logData), true);
        $logData['reminder'] = (bool)($logData['reminder'] ?? false);
        


        $processedData = $this->processFollowupData($logData);

        $followupLog = [
            'section' => $processedData['section'],
            'section_id' => $processedData['section_id'],
            'mode' => $processedData['mode'],
            'reminder' => $processedData['reminder'],
            'id' => uniqid(),
            'status' => static::$status['done'],
            'on' => $processedData['on'],
            'on_formatted' => MongoWrapper::getMongoDateTimeFromString($processedData['on']),
            'creator' => (new JWTWrapper())->getPayload()['id'],
            'created_date' => MongoWrapper::getMongoDateTime()
        ];

        $reminder = $processedData['reminder'];
        $log = 'Follow up done on ' . (new DateTime($processedData['on']))->format('d-m-Y H:i') . ' by ' . (new JWTWrapper())->getPayload()['name'];
        $logData = $processedData['note'] ?? '';
        $futureDate = (new DateTime($processedData['on'])) > new DateTime();

        if ($reminder || $futureDate) {
            $followupLog['status'] = static::$status['pending'];
            $followupLog['notes'][] = [
                'type' => 'note_for_meeting',
                'note' => $processedData['note'],
            ];
            $log = 'Follow-up appointment is set on ' . (new DateTime($processedData['on']))->format('d-m-Y H:i') . ' by ' . (new JWTWrapper())->getPayload()['name'];
            if ($reminder) {
                $log .= ' with reminder';
                (new Reminder())->insert([
                    'id' => $followupLog['id'],
                    'note' => $processedData['note'] ?? '',
                    'section_id' => $followupLog['section_id'],
                    'on' => $followupLog['on'],
                    'section' => $followupLog['section'],
                    'mode' => $followupLog['mode'],
                    'type' => 'follow_up',
                ]);
            }
        } else {
            $followupLog['notes'][] = [
                'type' => 'meeting_note',
                'note' => $processedData['note'],
            ];
        }

        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection('followup');
        $collection->insertOne($followupLog);

        (new Logger())->insert(
            section: $followupLog['section'],
            sectionID: $followupLog['section_id'],
            type: 'followup',
            title: $log,
            logData: $logData,
            user: $followupLog['creator']
        );

        return true;
    }

    /**
     * Retrieves followup logs for a specific section and section ID.
     *
     * @param string $section The section of the followup logs.
     * @param string $sectionID The ID of the section.
     * @return array List of followup logs.
     * @throws Exception If data retrieval fails.
     */
    public function get(string $section, string $sectionID): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection('followup');
        $dataFromDB = iterator_to_array($collection->find(
            ['section' => $section, 'section_id' => $sectionID],
            ['projection' => ['notes' => 1, 'mode' => 1, 'status' => 1, 'on' => 1, 'creator' => 1], 'sort' => ['_id' => -1]]
        ));

        foreach ($dataFromDB as &$data) {
            $data['_id'] = (string)$data['_id'];
            $data['status'] = array_search($data['status'], static::$status);
        }

        return $dataFromDB;
    }

    /**
     * Reschedules a followup log.
     *
     * @param string $id The ID of the followup log.
     * @param string $data JSON-encoded data containing the new schedule details.
     * @return bool True if the update was successful.
     * @throws Exception If date is missing or update fails.
     */
    public function reschedule(string $id, string $data): bool
    {
        $data = json_decode(html_entity_decode($data), true);
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection('followup');
        $mode = $data['mode'] ?? '';
        $on = $data['on'] ?? '';

        if ($on === '') {
            throw new Exception('Date is required for reschedule');
        }

        $updateData = [
            'on' => $on,
            'on_formatted' => MongoWrapper::getMongoDateTimeFromString($on),
        ];
        if ($mode !== '') {
            $updateData['mode'] = $mode;
        }

        $collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => $updateData, '$push' => ['notes' => ['type' => 'rescheduled', 'note' => $data['note'] ?? ""]]]
        );

        (new Reminder())->reschedule(newDateTime: $on, id: $id, type: 'follow_up');

        $dataFromDB = $collection->findOne(['_id' => new ObjectId($id)]);
        (new Logger())->insert(
            section: $dataFromDB['section'],
            sectionID: $dataFromDB['section_id'],
            type: 'followup',
            title: 'Follow up rescheduled to ' . (new DateTime($on))->format('d-m-Y H:i'),
            logData: $data['note'] ?? "",
            user: $dataFromDB['creator']
        );

        return true;
    }

    /**
     * Marks a followup log as done.
     *
     * @param string $id The ID of the followup log.
     * @param string $data JSON-encoded data containing the update details.
     * @return bool True if the update was successful.
     */
    public function meetingDone(string $id, string $data): bool
    {
        $data = json_decode(html_entity_decode($data), true);
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection('followup');
        $updateData = ['status' => static::$status['done']];
        $on = $data['on'] ?? '';
        $mode = $data['mode'] ?? '';

        if ($on !== '') {
            $updateData['on'] = $on;
            $updateData['on_formatted'] = MongoWrapper::getMongoDateTimeFromString($on);
        }
        if ($mode !== '') {
            $updateData['mode'] = $mode;
        }

        $collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => $updateData, '$push' => ['notes' => ['type' => 'meeting_note', 'note' => $data['note'] ?? "", 'on' => MongoWrapper::getMongoDateTimeFromString($on)]]]
        );

        (new Reminder())->markAsDoneByType(id: $id, type: 'follow_up');

        $dataFromDB = $collection->findOne(['_id' => new ObjectId($id)]);
        (new Logger())->insert(
            section: $dataFromDB['section'],
            sectionID: $dataFromDB['section_id'],
            type: 'followup',
            title: 'Follow up done',
            logData: $data['note'],
            user: $dataFromDB['creator']
        );

        return true;
    }

    /**
     * Marks a followup log as cancelled.
     *
     * @param string $id The ID of the followup log.
     * @param string $data JSON-encoded data containing the cancellation details.
     * @return bool True if the update was successful.
     */
    public function cancelled(string $id, string $data): bool
    {
        $data = json_decode(html_entity_decode($data), true);
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection('followup');

        $collection->updateOne(
            ['_id' => new ObjectId($id)],
            ['$set' => ['status' => static::$status['deleted']], '$push' => ['notes' => ['type' => 'cancelled', 'note' => $data['note'] ?? ""]]]
        );

        (new Reminder())->markAsCancelledByType(id: $id, type: 'follow_up');

        $dataFromDB = $collection->findOne(['_id' => new ObjectId($id)]);
        $note = $data['note'] ?? '';
        (new Logger())->insert(
            section: $dataFromDB['section'],
            sectionID: $dataFromDB['section_id'],
            type: 'followup',
            title: 'Follow up Cancelled',
            logData: $note,
            user: $dataFromDB['creator']
        );

        return true;
    }
}
