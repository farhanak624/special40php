<?php

namespace Library\Cache;

interface Base
{
    public function add(string $section, array $data): bool;
    public function update(string $section, array $data): bool;
    public function get(string $section, array $condition=[]): array;
}