<?php

namespace Library\Cache;

class Memcached implements Base
{
    private \Memcached $memcached;
    private string $multiUserSection = "";

    public function __construct(string $multiUserSection = "")
    {
        $this->multiUserSection = $multiUserSection;
        $this->memcached = new \Memcached();
        $this->memcached->addServer('localhost', 11211);
    }

    public function add(string $section, array $data): bool
    {
        $key = $this->getKey($section);
        $value = $this->getValue($section, $data);
        return $this->memcached->set($key, $value);
    }

    public function update(string $section, array $data): bool
    {
        return $this->add($section, $data);
    }

    public function get(string $section, array $condition = []): array
    {
        $key = $this->getKey($section);
        $jsonData = $this->memcached->get($key);
        if (empty($jsonData)) {
            return [];
        }
        $data = json_decode($jsonData, true);
        return $this->multiUserSection ? $data[$section] : $data;
    }

    private function getKey(string $section): string
    {
        return $this->multiUserSection ?: $section;
    }

    private function getValue(string $section, array $data): string
    {
        if ($this->multiUserSection) {
            $oldData = $this->memcached->get($this->multiUserSection);
            $oldData = $oldData ? json_decode($oldData, true) : [];
            $oldData[$section] = $data;
            return json_encode($oldData);
        }
        return json_encode($data);
    }
}