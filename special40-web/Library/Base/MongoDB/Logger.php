<?php

namespace Library\Base\MongoDB;

use Exception;
use Library\Databases\MongoDB\Wrapper as MongoWrapper;

class Logger
{
    private static string $collectionName = 'logs';
    public function insert(
        $section,
        $sectionID,
        $type,
        $title,
        $logData,
        $user=false
    ):bool{
        $mongo = MongoWrapper::getInstance();
        $collection = $mongo->getCollection(static::$collectionName);
        $collection->insertOne([
            'section'=>$section,
            'section_id'=>$sectionID,
            'type'=>$type,
            'title'=>$title,
            'logData'=>$logData,
            'user'=>$user,
            'on'=>MongoWrapper::getMongoDateTime()
        ]);
        return true;
    }


    /**
     * @throws Exception
     */
    public function get($section, $sectionID):array{
        $mongo = MongoWrapper::getInstance();
        $collection = $mongo->getCollection(static::$collectionName);
        $data =  iterator_to_array($collection->find([
            'section'=>$section,
            'section_id'=>$sectionID
        ],[
            'sort'=>[
                'on'=>-1
            ]
        ]));
        foreach ($data as $key=>$value){
            $data[$key]['on'] = MongoWrapper::getFormattedDate($value['on'],'Y-m-d H:i:s');
        }
        return $data;
    }
}