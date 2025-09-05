<?php declare(strict_types=1);

namespace Kevin\LinkedList\tests;

use InvalidArgumentException;
use Kevin\LinkedList\IntegerSortedLinkedList;
use PHPUnit\Framework\TestCase;
use Random\RandomException;
use function random_int;

final class IntegerSortedLinkedListTest extends TestCase
{
    const int NUM_INTEGERS = 50;

    /**
     * Test our auto sort feature, keeps the linked list sorted as Nodes
     * are added via SortedLinkedList::push, unshift
     *
     * @throws RandomException
     */
    public function testIntegerLinkedListAutoSortPush(): void
    {
        $linkedList = new IntegerSortedLinkedList(true);

        $integers = [];
        for ($i = 0; $i < self::NUM_INTEGERS; $i++) {
            $integers[] = random_int(0, 1000);
        }

        foreach ($integers as $integer) {
            $linkedList->push($integer);
        }
        $this->assertCount(self::NUM_INTEGERS, $linkedList);

        echo sprintf("%s\n", $linkedList->serialize());

        $linkedList->unshift(777);

        echo "\n---> AUTO SORTED after 777 --->\n";

        echo sprintf("%s\n", $linkedList->serialize());
    }

    /**
     * We validate that we cannot put strings in our IntegerSortedLinkedList.
     */
    public function testValidateViaAdd(): void
    {
        $linkedList = new IntegerSortedLinkedList();

        $this->expectException(InvalidArgumentException::class);
        $linkedList->add(2, 'my string');
    }

    public function testValidateViaPush(): void
    {
        $linkedList = new IntegerSortedLinkedList();

        $this->expectException(InvalidArgumentException::class);
        $linkedList->push('my string');
    }

    public function testValidateViaUnshift(): void
    {
        $linkedList = new IntegerSortedLinkedList();

        $this->expectException(InvalidArgumentException::class);
        $linkedList->unshift('my string');
    }
}
