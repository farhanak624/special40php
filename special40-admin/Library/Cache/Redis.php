<?php

namespace Library\Cache;

use Library\Cache\Base;

class Redis implements Base
{
    public function add(string $section, array $data): bool
    {
        return true;
    }

    public function update(string $section, array $data): bool
    {
        return true;
    }

    public function get(string $section, array $condition = []): array
    {
        return [];
    }

}