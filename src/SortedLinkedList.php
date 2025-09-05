<?php

namespace Kevin\LinkedList;

use SplDoublyLinkedList;

/**
 * Our base sorted linked list class, we extend PHP's SL.
 * @template TValue
 * @extends SplDoublyLinkedList<TValue>
 */
class SortedLinkedList extends SplDoublyLinkedList
{
    public function __construct(private readonly bool $autoSort = false)
    {
    }

    public function push(mixed $value): void
    {
        parent::push($value);

        if ($this->autoSort) {
            $this->insertionSort();
        }
    }

    public function unshift(mixed $value): void
    {
        parent::unshift($value);

        if ($this->autoSort) {
            $this->insertionSort();
        }
    }

    /**
     * @return SortedLinkedList<mixed>
     */
    public function sort(): SortedLinkedList
    {
        return $this->mergeSort($this);
    }

    /**
     * @param SortedLinkedList<mixed> $linkedList
     * @return SortedLinkedList<mixed>
     */
    protected function mergeSort(SortedLinkedList $linkedList): SortedLinkedList
    {
        if ($linkedList->count() <= 1) {
            // considered sorted.
            return $linkedList;
        }
        $listCount = $linkedList->count();
        $left = new SortedLinkedList();
        $right = new SortedLinkedList();

        // split our list
        $linkedList->rewind();
        foreach ($linkedList as $index => $item) {
            if ($index < ($listCount/2)) {
                $left->push($item);
            } else {
                $right->push($item);
            }
        }

        // sort sub-lists, recursive.
        $left = $this->mergeSort($left);
        $right = $this->mergeSort($right);

        return $this->merge($left, $right);
    }

    /**
     * @param SortedLinkedList<mixed> $left
     * @param SortedLinkedList<mixed> $right
     * @return SortedLinkedList<mixed>
     */
    private function merge(SortedLinkedList $left, SortedLinkedList $right): SortedLinkedList
    {
        $result = new SortedLinkedList();

        while (!$left->isEmpty() && !$right->isEmpty()) {
            if ($left->offsetGet(0) <= $right->offsetGet(0)) {
                $result->push($left->offsetGet(0));
                $left->shift();
            } else {
                $result->push($right->offsetGet(0));
                $right->shift();
            }
        }
        while (!$left->isEmpty()) {
            $result->push($left->offsetGet(0));
            $left->shift();
        }
        while (!$right->isEmpty()) {
            $result->push($right->offsetGet(0));
            $right->shift();
        }

        return $result;
    }

    private function insertionSort(): void
    {
        if ($this->count() >= 1) {
            $i = 1;
            while ($i < $this->count()) {
                $x = $this->offsetGet($i);
                $j = $i;
                while ($j > 0 && $this->offsetGet($j -1) > $x) {
                    $this->offsetSet($j, $this->offsetGet($j - 1));
                    $j = $j - 1;
                }
                $this->offsetSet($j, $x);
                $i = $i + 1;
            }
        }
    }
}
