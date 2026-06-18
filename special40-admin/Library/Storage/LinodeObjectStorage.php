<?php

namespace Library\Storage;

use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use Library\Tools\Debug;

class LinodeObjectStorage
{
    private S3Client $s3Client;
    private string $bucket;

    public function __construct(string $bucket)
    {
        $credentials = \App\Configs\API\Storage\LinodeObjectStorage::getCredentials();
        $this->s3Client = new S3Client($credentials);
        $this->bucket = $bucket;
    }

    public function uploadDocument(string $key, string $filePath): array
    {
        $result = $this->s3Client->putObject([
            'Bucket' => $this->bucket,
            'Key' => $key,
            'SourceFile' => $filePath,
            'ACL' => 'public-read',
        ]);
        return [
            'ObjectURL' => $this->getDocumentUrl($key),
            'ETag' => $result['ETag'],
        ];
    }

    public function getDocumentUrl(string $key): string
    {
        return $this->s3Client->getObjectUrl($this->bucket, $key);
    }

    public function deleteDocument(string $key): bool
    {
        try {
            $this->s3Client->deleteObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);
            return true;
        } catch (AwsException $e) {
            error_log($e->getMessage());
            return false;
        }
    }
}