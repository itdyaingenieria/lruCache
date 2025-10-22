<?php
namespace Domain;

interface LRUCacheInterface {
    public function get(string $key);
    public function put(string $key, $value): void;
}
