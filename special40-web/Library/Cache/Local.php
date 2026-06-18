<?php

namespace Library\Cache;

class Local implements Base
{
    private string $cacheDir;
    private string $folderName = "";

    public function __construct(string $folderName = "")
    {
        $this->folderName = $folderName ? $folderName . "/" : "";
        $path = str_replace('/public', "", $_SERVER['DOCUMENT_ROOT']);
        $this->cacheDir = $path . '/Cache/' . $this->folderName;
    }

    public function add(string $section, array $data): bool
    {
        $this->ensureCacheDirExists();
        $filePath = $this->getFilePath($section);
        $this->deleteFileIfExists($filePath);
        return $this->writeToFile($filePath, $data);
    }

    public function update(string $section, array $data): bool
    {
        return $this->add($section, $data);
    }

    public function get(string $section, array $condition = []): array
    {
        $filePath = $this->getFilePath($section);
        return $this->readFromFile($filePath);
    }

    private function ensureCacheDirExists(): void
    {
        if (!is_dir($this->cacheDir)) {
            mkdir($this->cacheDir, 0755, true);
        }
    }

    private function getFilePath(string $section): string
    {
        return $this->cacheDir . '/' . $section . '.json';
    }

    private function deleteFileIfExists(string $filePath): void
    {
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    private function writeToFile(string $filePath, array $data): bool
    {
        $jsonData = json_encode($data);
        $result = file_put_contents($filePath, $jsonData);
        chmod($filePath, 0755);
        return $result !== false;
    }

    private function readFromFile(string $filePath): array
    {
        if (file_exists($filePath)) {
            $jsonData = file_get_contents($filePath);
            return json_decode($jsonData, true);
        }
        return [];
    }
}