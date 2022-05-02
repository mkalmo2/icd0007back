<?php

class Item {
    public ?string $id;
    public ?string $text;

    public function __construct(?string $id, ?string $text) {
        $this->id = $id;
        $this->text = $text;
    }
}

