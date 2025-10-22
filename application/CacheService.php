<?php
namespace Application;

use Domain\LRUCacheInterface;

class CacheService {
    private LRUCacheInterface $cache;

    public function __construct(LRUCacheInterface $cache) {
        $this->cache = $cache;
    }

    public function runDemo(): void {
        $this->cache->put("a", 1);
        $this->cache->put("b", 2);
        $this->cache->put("c", 3);

        echo "get(a): " . $this->cache->get("a") . PHP_EOL;

        $this->cache->put("d", 4);
        echo "get(b): " . var_export($this->cache->get("b"), true) . PHP_EOL;
    }
}
