<?php

namespace Library\Base\MongoDB;

use Exception;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;
use Library\Tools\JWTWrapper;
use MongoDB\BSON\ObjectId;

class Notes
{
    /**
     * @throws Exception
     */
    private function processNoteData(array $noteData): array
    {
        MongoWrapper::validator($noteData, [
            'note' => 'string',
            'admin_only' => 'bool',
            'user_only' => 'bool',
            'id' => 'string',
            'section' => 'string',
            'section_id' => 'string'
        ]);
        return $noteData;
    }

    /**
     * @throws Exception
     */
    public function insert(string $noteData): bool
    {
        $noteData = json_decode(html_entity_decode($noteData), true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("Invalid JSON data.");
        }

        $processedData = $this->processNoteData($noteData);

        $note = [
            'section' => $processedData['section'],
            'section_id' => $processedData['section_id'],
            'note' => $processedData['note'],
            'admin_only' => isset($processedData['admin_only']) ? (bool)$processedData['admin_only'] : false,
            'user_only' => isset($processedData['user_only']) ? (bool)$processedData['user_only'] : false,
            'id' => (string)new ObjectId(), // Using ObjectId for unique identification
            'status' => 1,
            'on' => MongoWrapper::getMongoDateTime(),
            'creator' => (new JWTWrapper())->getPayload()['id']
        ];

        try {
            $mongo = new MongoWrapper();
            $collection = $mongo->getCollection('notes');
            $collection->insertOne($note);
        } catch (Exception $e) {
            throw new Exception("Error inserting note: " . $e->getMessage());
        }

        return true;
    }

    /**
     * @throws Exception
     */
    public function get(string $section, string $sectionID): array
    {
        try {
            $mongo = new MongoWrapper();
            $collection = $mongo->getCollection('notes');
            $data = iterator_to_array($collection->find([
                'section' => $section,
                'section_id' => $sectionID
            ], [
                'sort' => ['on' => 1] // Sorting by date/time of note creation
            ]));

            foreach ($data as $key => $note) {
                $data[$key]['on'] = MongoWrapper::getFormattedDate($note['on']);
            }
        } catch (Exception $e) {
            throw new Exception("Error retrieving notes: " . $e->getMessage());
        }

        return $data;
    }
}
