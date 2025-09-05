<?php

namespace Kevin\LinkedList;

use InvalidArgumentException;

/**
 * A doubly linked list for integers ONLY.
 * @template TValue
 * @extends SortedLinkedList<TValue>
 * @implements SortedLinkedListInterface<TValue>
 */
class IntegerSortedLinkedList extends SortedLinkedList implements SortedLinkedListInterface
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
        if (!is_integer($value)) {
            throw new InvalidArgumentException(sprintf(
                'Node value must be an integer, we got a %s instead.',
                gettype($value)
            ));
        }
    }
}
