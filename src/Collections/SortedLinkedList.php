<?php

declare(strict_types=1);

namespace App\Collections;

/**
 * A sorted singly linked list that accepts only one type of values: int or string.
 *
 * @template T of int|string
 * @implements \IteratorAggregate<int, T>
 */
class SortedLinkedList implements \IteratorAggregate, \Countable
{
    /** @var Node<T>|null */
    private ?Node $head = null;

    /** @var string */
    private string $type;

    /** @var int<0, max> */
    private int $count = 0;

    /**
     * @param string $type Either "int" or "string"
     */
    public function __construct(string $type)
    {
        if (!in_array($type, ['int', 'string'], true)) {
            throw new \InvalidArgumentException("Type must be 'int' or 'string'.");
        }
        $this->type = $type;
    }

    /**
     * Insert a value in sorted order.
     *
     * @param T $value
     */
    public function add(int|string $value): void
    {
        $this->assertType($value);

        /** @var Node<T> $newNode */
        $newNode = new Node($value);

        if ($this->head === null || $value < $this->head->value) {
            $newNode->next = $this->head;
            $this->head = $newNode;
        } else {
            $current = $this->head;
            while ($current->next !== null && $current->next->value <= $value) {
                $current = $current->next;
            }
            $newNode->next = $current->next;
            $current->next = $newNode;
        }

        $this->count++;
    }

    /**
     * Remove first occurrence of a value.
     *
     * @param T $value
     * @return bool True if removed, false otherwise.
     */
    public function remove(int|string $value): bool
    {
        $this->assertType($value);

        if ($this->head === null) {
            return false;
        }

        if ($this->head->value === $value) {
            $this->head = $this->head->next;
            $this->count = max(0, $this->count - 1);
            return true;
        }

        $current = $this->head;
        while ($current->next !== null && $current->next->value !== $value) {
            $current = $current->next;
        }

        if ($current->next !== null) {
            $current->next = $current->next->next;
            $this->count = max(0, $this->count - 1);
            return true;
        }

        return false;
    }

    public function contains(int|string $value): bool
    {
        $this->assertType($value);
        $current = $this->head;

        while ($current !== null) {
            if ($current->value === $value) {
                return true;
            }
            $current = $current->next;
        }

        return false;
    }

    /**
     * @return int<0, max>
     */
    public function count(): int
    {
        return $this->count;
    }

    /**
     * @return \Generator<T>
     */
    public function getIterator(): \Traversable
    {
        $current = $this->head;
        /** @var Node<T>|null $current */
        while ($current !== null) {
            yield $current->value;
            $current = $current->next;
        }
    }

    public function __toString(): string
    {
        return '[' . implode(', ', iterator_to_array($this)) . ']';
    }

    private function assertType(mixed $value): void
    {
        if ($this->type === 'int' && !is_int($value)) {
            throw new \InvalidArgumentException("Expected int, got " . get_debug_type($value));
        }

        if ($this->type === 'string' && !is_string($value)) {
            throw new \InvalidArgumentException("Expected string, got " . get_debug_type($value));
        }
    }
}
