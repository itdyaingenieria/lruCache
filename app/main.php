<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Infrastructure\LRUCache;
use Application\CacheService;

$service = new CacheService(new LRUCache(3));
$service->runDemo();
