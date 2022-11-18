<?php

$error = true;

header('Content-Type: application/json');

if ($error) {
    http_response_code(400);

    print json_encode(["errors" => ['Nimi peab olema 2 kuni 20 märki.']]);
} else {
    print json_encode(new Person(1, 'Alice'));
}





class Person {

    public int $id;
    public string $name;

    public function __construct(int $id, string $name) {
        $this->id = $id;
        $this->name = $name;
    }
}