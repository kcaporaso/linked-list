<?php

namespace Kevin\LinkedList;

/**
 * @template TValue
 */
interface SortedLinkedListInterface
{
    /**
     * @return SortedLinkedList<TValue>
     */
    public function sort(): SortedLinkedList;
}
