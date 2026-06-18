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
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->counterCollection);
        /*if (!isset($this->availableCounters[$counterName])) {
            throw new \InvalidArgumentException("Counter '$counterName' is not available.");
        }*/
        $result = $collection->findOneAndUpdate(
            ['name' => $counterName],
            ['$inc' => ['value' => $value]],
            ['upsert' => true, 'returnDocument' => \MongoDB\Operation\FindOneAndUpdate::RETURN_DOCUMENT_AFTER]
        );
        return $result['value'];
    }

    /**
     * Decrements a counter by a specified value. If the counter does not exist, it will be initialized with the starting value.
     *
     * @param string $counterName The name of the counter to be decremented.
     * @param int $value The value to decrement the counter by. Default is 1.
     *
     * @return int
     */
    public function decrement(string $counterName, int $value = 1): int
    {
        $mongo = new MongoWrapper();
        $collection = $mongo->getCollection($this->counterCollection);
        /*if (!isset($this->availableCounters[$counterName])) {
            throw new \InvalidArgumentException("Counter '$counterName' is not available.");
        }*/
        $result = $collection->findOneAndUpdate(
            ['name' => $counterName],
            ['$inc' => ['value' => -$value]],
            ['upsert' => true, 'returnDocument' => \MongoDB\Operation\FindOneAndUpdate::RETURN_DOCUMENT_AFTER]
        );
        return $result['value'];
    }
}
