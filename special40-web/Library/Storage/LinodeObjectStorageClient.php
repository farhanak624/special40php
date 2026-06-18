<?php

use Linode\ObjectStorage\ObjectStorageClient;

class LinodeObjectStorageClient
{
    private $client;

    public function __construct($endpoint, $accessKey, $secretKey)
    {
        $this->client = new ObjectStorageClient([
            'endpoint' => $endpoint,
            'accessKey' => $accessKey,
            'secretKey' => $secretKey,
        ]);
    }

    public function putObject($bucket, $file, $contents)
    {
        $this->client->putObject($bucket, $file, $contents);
    }

    public function getObject($bucket, $file)
    {
        return $this->client->getObject($bucket, $file);
    }

    public function deleteObject($bucket, $file)
    {
        $this->client->deleteObject($bucket, $file);
    }

    public function listObjects($bucket)
    {
        return $this->client->listObjects($bucket);
    }
}