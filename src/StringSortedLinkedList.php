<?php

namespace Kevin\LinkedList;

use InvalidArgumentException;

/**
 * A doubly linked list for strings ONLY.
 * @template TValue
 * @extends SortedLinkedList<TValue>
 * @implements SortedLinkedListInterface<TValue>
 */
class StringSortedLinkedList extends SortedLinkedList implements SortedLinkedListInterface
{
    public function push(mixed $value): void
    {
        $this->validate($value);

        parent::push($value);
    }

    public function add(int $index, mixed $value): void
    {
        $this->validate($value);

        parent::add($index, $value);
    }

    public function unshift(mixed $value): void
    {
        $this->validate($value);

        parent::unshift($value);
    }

    private function validate(mixed $value): void
    {
        if (!is_string($value)) {
            throw new InvalidArgumentException(sprintf(
                'Node value must be a string, we got a %s instead.',
                gettype($value)
            ));
        }
    }
}
