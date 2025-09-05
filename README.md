# SortedLinkedList Library
- Author: Kevin Caporaso <kevin@capnet.cc>
- Support for separate integer and string linked lists
- Ability to not auto sort during push/unshift function

# Install 
- Assuming our library was in a public repo like packagist.org
  - `composer require "kevin/linked-list"`
  
# Sample usage

```<?php
 use Kevin\LinkedList\IntegerSortedLinkedList;

 class MyClass {
    public function sample()
    {
       $linkedList = new IntegerSortedLinkedList(true);
       
       // add integers to the list.
       $linkedList->push(4);
       $linkedList->unshift(99);
       
       // print your serialized linked list
       echo sprintf("%s\n", $linkedList->serialize());
    }
 }
```

# Testing
- The 'tests' directory contains PHPUnit tests to test the integer and string link lists.
    - `./vendor/bin/phpunit tests`