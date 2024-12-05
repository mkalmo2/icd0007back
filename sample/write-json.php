<?php

class Person {
    private int $weight = 60;

    public function __construct(public string $name,
                                public int $age) {
    }
}

$person = new Person('Alice', 20);

$jsonAsText = json_encode($person);

print $jsonAsText;
