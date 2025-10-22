<?php

use PHPUnit\Framework\TestCase;
use Infrastructure\LRUCache;

class LRUCacheTest extends TestCase
{

    public function testPutAndGetValues()
    {
        $cache = new LRUCache(2);
        $cache->put("a", 1);
        $cache->put("b", 2);
        $this->assertEquals(1, $cache->get("a"));
        $this->assertEquals(2, $cache->get("b"));
    }

    public function testEvictionOfLeastRecentlyUsed()
    {
        $cache = new LRUCache(2);
        $cache->put("a", 1);
        $cache->put("b", 2);
        $cache->get("a");
        $cache->put("c", 3);
        $this->assertNull($cache->get("b"));
        $this->assertEquals(1, $cache->get("a"));
        $this->assertEquals(3, $cache->get("c"));
    }
}
