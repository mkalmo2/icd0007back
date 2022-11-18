<?php

$jsonAsText = '{ "name": "Alice", "age": 20 }';

$object = json_decode($jsonAsText);

print_r($object);

print $object->name . PHP_EOL;
print $object->age;
