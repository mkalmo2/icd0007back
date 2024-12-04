<?php

class Item {
    public ?string $id;
    public ?string $text;
    public int $done;

    public function __construct(?string $id, ?string $text, int $done) {
        $this->id = $id;
        $this->text = $text;
        $this->done = $done;
    }
}

