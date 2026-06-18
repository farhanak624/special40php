<?php

namespace Library\Base\MongoDB;

use Library\Databases\MongoDB\Wrapper as MongoWrapper;

/**
 * Counters class manages the counters stored in MongoDB, including initializing, incrementing, and decrementing them.
 */
class Counters
{

    /**
     * Name of the MongoDB collection used to store counters.
     * Example: 'counters'
     *
     * @var string
     */
    private string $counterCollection = 'counters';

    /**
     * Increments a counter by a specified value. If the counter does not exist, it will be initialized with the starting value.
     *
     * @param string $counterName The name of the counter to be incremented.
     * @param int $value The value to increment the counter by. Default is 1.
     *
     * @return int
     */
    public function increment(string $counterName, int $value = 1): int
    {
        if ($value <= 0) {
            throw new \InvalidArgumentException("Increment value must be positive");
        }
        return $this->modify($counterName, $value);
    }

    /**
     * Decrements a counter by a specified value. If the counter does not exist, it will be initialized with the starting value.
     *
     * @param string $counterName The name of the counter to be decremented.
     * @param int $value The value to decrement the counter by. Default is 1.
     *
     * @return int
     */
    /*public function decrement(string $counterName, int $value = 1): int
    {
        if ($value <= 0) {
            throw new \InvalidArgumentException("Increment value must be positive");
        }

        if (!isset($this->availableCounters[$counterName])) {
            throw new \InvalidArgumentException("Counter '$counterName' is not available.");
        }
        $mongo = MongoWrapper::getInstance();
        $collection = $mongo->getCollection($this->counterCollection);
        if (!isset($this->availableCounters[$counterName])) {
            throw new \InvalidArgumentException("Counter '$counterName' is not available.");
        }
        $result = $collection->findOneAndUpdate(
            ['name' => $counterName],
            ['$inc' => ['value' => -$value]],
            ['upsert' => true, 'returnDocument' => \MongoDB\Operation\FindOneAndUpdate::RETURN_DOCUMENT_AFTER]
        );
        if ($result === null) {
            throw new \RuntimeException("Failed to decrement counter '$counterName'");
        }
        return (int)$result['value'];
    }*/


    public function decrement(string $counterName, int $value = 1): int
    {
        if ($value <= 0) {
            throw new \InvalidArgumentException("Decrement value must be positive");
        }
        return $this->modify($counterName, -$value);
    }

    private function modify(string $counterName, int $valueChange): int
    {

        $mongo = MongoWrapper::getInstance();
        $collection = $mongo->getCollection($this->counterCollection);

        $result = $collection->findOneAndUpdate(
            ['name' => $counterName],
            [
                '$inc' => ['value' => $valueChange],
                '$setOnInsert' => [
                    'createdAt' => new \MongoDB\BSON\UTCDateTime()
                ]
            ],
            [
                'upsert' => true,
                'returnDocument' => \MongoDB\Operation\FindOneAndUpdate::RETURN_DOCUMENT_AFTER
            ]
        );

        if ($result === null) {
            throw new \RuntimeException("Failed to update counter '$counterName'");
        }

        return (int)$result['value'];
    }

}
