<?php

namespace Library\Base\MongoDB;

use Exception;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

/**
 * Class Reminder
 * Handles CRUD operations for reminders in MongoDB.
 */
class Reminder
{
    /**
     * Status codes for reminders.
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
     * Processes and validates reminder data.
     *
     * @param array $reminderData Data to be processed and validated.
     * @return array Processed data.
     * @throws Exception If validation fails.
     */
    private function processReminderData(array $reminderData): array
    {
        MongoWrapper::validator($reminderData, [
            'note' => 'string',
            'id' => 'string',
            'on' => 'string',
            'type' => 'string',
            'type_id' => 'string',
            'mode' => 'string',
            'section' => 'string',
            'section_id' => 'string',
        ]);
        return $reminderData;
    }

    /**
     * Inserts a new reminder into the database.
     *
     * @param array $reminderData Data for the new reminder.
     * @return bool True if insertion was successful.
     * @throws Exception If data processing fails.
     */
    public function insert(array $reminderData): bool
    {
        $processedData = $this->processReminderData($reminderData);
        $reminder = [
            'section' => $processedData['section'],
            'section_id' => $processedData['section_id'],
            'type' => $processedData['type'] ?? 'reminder',
            'type_id' => $processedData['type_id'] ?? "",
            'note' => $processedData['note'],
            'mode' => $processedData['mode'] ?? '',
            'on' => $processedData['on'],
            'id' => time(), // Use current time as an ID
            'status' => static::$status['pending'], // Default to 'pending'
            'creator' => (new JWTWrapper())->getPayload()['id'],
            'created_date' => MongoWrapper::getMongoDateTime()
        ];
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection(collectionName: 'reminders');
        $collection->insertOne($reminder);
        return true;
    }

    /**
     * Retrieves reminders for a specific section and section ID.
     *
     * @param string $section The section of the reminders.
     * @param string $sectionID The ID of the section.
     * @return array List of reminders.
     */
    public function get(string $section, string $sectionID): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection(collectionName: 'reminders');
        $data = iterator_to_array($collection->find([
            'section' => $section,
            'section_id' => $sectionID
        ], [
            'sort' => ['status' => -1]
        ]));
        foreach ($data as &$item) {
            $item["_id"] = (string)$item["_id"];
        }
        return $data;
    }

    /**
     * Checks reminders that need attention based on the current time.
     *
     * @return array List of reminders that need attention.
     */
    public function checkReminders(): array
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection(collectionName: 'reminders');
        $query = [
            'status' => static::$status['pending'],
            'creator' => (new JWTWrapper())->getPayload()['id'],
            '$expr' => [
                '$lte' => [
                    [
                        '$dateFromString' => ['dateString' => '$on']
                    ],
                    MongoWrapper::getMongoDateTime()
                ]
            ]
        ];
        return iterator_to_array($collection->find($query));
    }

    /**
     * Reschedules a reminder to a new date and time.
     *
     * @param string $newDateTime The new date and time for the reminder.
     * @param string $id The ID of the reminder to reschedule.
     * @param string $type Optional. The type of reminder if using `type_id`.
     * @return bool True if the update was successful.
     */
    public function reschedule(string $newDateTime, string $id, string $type = ""): bool
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection(collectionName: 'reminders');
        $condition = $type ? [
            'type' => $type,
            'type_id' => $id
        ] : [
            '_id' => new ObjectId($id)
        ];
        if (!$type && !$id) {
            return false; // Invalid parameters
        }
        $collection->updateOne($condition, [
            '$set' => ['on' => $newDateTime]
        ]);
        return true;
    }

    /**
     * Marks a reminder as done using its ID.
     *
     * @param string $id The ID of the reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsDoneByID(string $id): bool
    {
        return $this->changeStatus('done', $id);
    }

    /**
     * Marks a reminder as pending using its ID.
     *
     * @param string $id The ID of the reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsPendingByID(string $id): bool
    {
        return $this->changeStatus('pending', $id);
    }

    /**
     * Marks a reminder as cancelled using its ID.
     *
     * @param string $id The ID of the reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsCancelledByID(string $id): bool
    {
        return $this->changeStatus('cancelled', $id);
    }

    /**
     * Marks a reminder as deleted using its ID.
     *
     * @param string $id The ID of the reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsDeletedByID(string $id): bool
    {
        return $this->changeStatus('deleted', $id);
    }

    /**
     * Marks a reminder as done using its type and ID.
     *
     * @param string $id The ID of the reminder.
     * @param string $type The type of reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsDoneByType(string $id, string $type): bool
    {
        return $this->changeStatus('done', $id, $type);
    }

    /**
     * Marks a reminder as pending using its type and ID.
     *
     * @param string $id The ID of the reminder.
     * @param string $type The type of reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsPendingByType(string $id, string $type): bool
    {
        return $this->changeStatus('pending', $id, $type);
    }

    /**
     * Marks a reminder as cancelled using its type and ID.
     *
     * @param string $id The ID of the reminder.
     * @param string $type The type of reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsCancelledByType(string $id, string $type): bool
    {
        return $this->changeStatus('cancelled', $id, $type);
    }

    /**
     * Marks a reminder as deleted using its type and ID.
     *
     * @param string $id The ID of the reminder.
     * @param string $type The type of reminder.
     * @return bool True if the status update was successful.
     */
    public function markAsDeletedByType(string $id, string $type): bool
    {
        return $this->changeStatus('deleted', $id, $type);
    }

    /**
     * Changes the status of a reminder.
     *
     * @param string $status The new status.
     * @param string $id The ID of the reminder.
     * @param string $type Optional. The type of reminder if using `type_id`.
     * @return bool True if the status update was successful.
     */
    public function changeStatus(string $status, string $id, string $type = ""): bool
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection(collectionName: 'reminders');
        $condition = $type ? [
            'type' => $type,
            'type_id' => $id
        ] : [
            '_id' => new ObjectId($id)
        ];
        if (!$type && !$id) {
            return false; // Invalid parameters
        }
        $collection->updateOne($condition, [
            '$set' => ['status' => static::$status[$status]]
        ]);
        return true;
    }
}
