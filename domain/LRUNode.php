<?php
namespace Domain;

class LRUNode {
    public string $key;
    public $value;
    public ?LRUNode $prev = null;
    public ?LRUNode $next = null;

    public function __construct(string $key, $value) {
        $this->key = $key;
        $this->value = $value;
    }
}
