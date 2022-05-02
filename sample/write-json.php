<?php

class Person {
    public string $name;
    public int $age;
    private int $weight = 60;

    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->age = $age;
    }
}

$person = new Person('Alice', 20);

$jsonAsText = json_encode($person);

print $jsonAsText;
