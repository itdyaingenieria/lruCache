<?php

namespace Infrastructure;

use Domain\LRUCacheInterface;
use Domain\LRUNode;

class LRUCache implements LRUCacheInterface
{
    private int $capacity;
    private array $map = [];
    private ?LRUNode $head = null;
    private ?LRUNode $tail = null;

    public function __construct(int $capacity)
    {
        $this->capacity = $capacity;
    }

    /**
     * Retrieves the value associated with the given key from the cache.
     * If the key exists, it moves the corresponding node to the head of the list
     * to mark it as recently used.
     *
     * @param string $key The key to look up in the cache.
     * @return mixed|null The value associated with the key, or null if not found.
     */
    public function get(string $key)
    {
        if (!isset($this->map[$key])) return null;
        $node = $this->map[$key];
        $this->moveToHead($node);
        return $node->value;
    }

    /**
     * Inserts or updates the value associated with the given key in the cache.
     * If the key already exists, it updates the value and moves the node to the head
     * of the list. If the key does not exist, it creates a new node and adds it to the head.
     * If the cache exceeds its capacity, it removes the least recently used item from the cache.
     * @param string $key The key to insert or update in the cache.
     * @param mixed $value The value to associate with the key.
     */
    public function put(string $key, $value): void
    {
        if (isset($this->map[$key])) {
            $node = $this->map[$key];
            $node->value = $value;
            $this->moveToHead($node);
            return;
        }

        $node = new LRUNode($key, $value);
        $this->map[$key] = $node;
        $this->addNode($node);

        if (count($this->map) > $this->capacity) {
            $this->removeTail();
        }
    }

    /**
     * Adds a new node to the head of the doubly linked list.
     * @param LRUNode $node The node to add.
     */
    private function addNode(LRUNode $node): void
    {
        $node->next = $this->head;
        if ($this->head) $this->head->prev = $node;
        $this->head = $node;
        if (!$this->tail) $this->tail = $node;
    }


    /**     * Moves the given node to the head of the doubly linked list.
     * @param LRUNode $node The node to move.
     */
    private function moveToHead(LRUNode $node): void
    {
        if ($node === $this->head) return;
        if ($node->prev) $node->prev->next = $node->next;
        if ($node->next) $node->next->prev = $node->prev;
        if ($node === $this->tail) $this->tail = $node->prev;

        $node->prev = null;
        $node->next = $this->head;
        if ($this->head) $this->head->prev = $node;
        $this->head = $node;
    }

    /**
     * Removes the tail node (least recently used) from the doubly linked list and the map.
     */
    private function removeTail(): void
    {
        if (!$this->tail) return;
        $oldTail = $this->tail;
        unset($this->map[$oldTail->key]);
        $this->tail = $oldTail->prev;
        if ($this->tail) {
            $this->tail->next = null;
        } else {
            // list became empty
            $this->head = null;
        }

        // unlink old tail to help GC
        $oldTail->prev = null;
        $oldTail->next = null;
    }

    /**
     * Dumps the current state of the cache as an array of strings in "key:value" format.
     * @return array An array representing the current state of the cache.
     */
    public function dump(): array
    {
        $node = $this->head;
        $result = [];
        while ($node) {
            $result[] = "{$node->key}:{$node->value}";
            $node = $node->next;
        }
        return $result;
    }
}
