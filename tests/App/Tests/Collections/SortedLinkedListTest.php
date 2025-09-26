<?php

declare(strict_types=1);

namespace App\Tests\Collections;

use PHPUnit\Framework\TestCase;
use App\Collections\SortedLinkedList;

final class SortedLinkedListTest extends TestCase
{
    public function testAddKeepsOrder(): void
    {
        $list = new SortedLinkedList('int');
        $list->add(5);
        $list->add(1);
        $list->add(3);

        $this->assertSame('[1, 3, 5]', (string) $list);
    }

    public function testContainsAndRemove(): void
    {
        $list = new SortedLinkedList('string');
        $list->add('c');
        $list->add('a');
        $list->add('b');

        $this->assertTrue($list->contains('b'));
        $this->assertFalse($list->contains('z'));

        $this->assertTrue($list->remove('b'));
        $this->assertFalse($list->remove('z'));

        $this->assertSame('[a, c]', (string) $list);
    }

    public function testTypeSafety(): void
    {
        $list = new SortedLinkedList('int');
        $this->expectException(\InvalidArgumentException::class);
        $list->add('not an int');
    }

    public function testCountable(): void
    {
        $list = new SortedLinkedList('int');
        $list->add(2);
        $list->add(4);
        $this->assertCount(2, $list);
    }
}
