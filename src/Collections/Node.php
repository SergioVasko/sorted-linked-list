<?php

declare(strict_types=1);

namespace App\Collections;

/**
 * @internal
 * @template T of int|string
 */
class Node
{
    /** @var T */
    public int|string $value;

    /** @var Node<T>|null */
    public ?Node $next = null;

    /**
     * @param int|string $value
     */
    public function __construct(int|string $value)
    {
        $this->value = $value;
    }
}
