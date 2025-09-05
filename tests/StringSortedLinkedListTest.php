<?php declare(strict_types=1);

namespace Kevin\LinkedList\tests;

use InvalidArgumentException;
use Kevin\LinkedList\StringSortedLinkedList;
use PHPUnit\Framework\TestCase;
use Random\RandomException;
use function random_int;

final class StringSortedLinkedListTest extends TestCase
{
    const int NUM_STRINGS = 50;
    const int MAX_STRING_LENGTH = 20;
    const int MIN_STRING_LENGTH = 3;

    /**
     * Tests our string linked list with auto sort off, we decide when to sort.
     * @throws RandomException
     */
    public function testStringLinkedListSort(): void
    {
        $linkedList = new StringSortedLinkedList();
        $engAlphabet = ['A','B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K', 'L',
            'M', 'N', 'O', 'P', 'Q', 'R', 'S', 'T', 'U', 'V', 'W', 'X', 'Y', 'Z'];
        $strings = [];
        // generate random strings.
        for ($i = 0; $i < self::NUM_STRINGS; $i++) {
            $alpha = '';
            for ($j = 0; $j < random_int(self::MIN_STRING_LENGTH, self::MAX_STRING_LENGTH); $j++) {
                $alpha .= $engAlphabet[random_int(0, 25)];
            }
            $strings[] = $alpha;
        }

        foreach ($strings as $string) {
            $linkedList->push($string);
        }
        $this->assertCount(self::NUM_STRINGS, $linkedList);
        echo "\n-->> GENERATE RANDOM STRINGS -->>\n";

        echo sprintf("%s\n", $linkedList->serialize());

        echo "\n-->> SORTED STRINGS -->>\n";
        $sortedList = $linkedList->sort();

        echo sprintf("%s\n", $sortedList->serialize());
    }

    /**
     * We validate that we cannot put integers in our StringSortedLinkedList
     */
    public function testValidateViaAdd(): void
    {
        $linkedList = new StringSortedLinkedList();

        $this->expectException(InvalidArgumentException::class);

        $linkedList->add(2, 123);
    }

    public function testValidateViaPush(): void
    {
        $linkedList = new StringSortedLinkedList();

        $this->expectException(InvalidArgumentException::class);

        $linkedList->push(123);
    }

    public function testValidateViaUnshift(): void
    {
        $linkedList = new StringSortedLinkedList();

        $this->expectException(InvalidArgumentException::class);

        $linkedList->unshift(123);
    }
}
