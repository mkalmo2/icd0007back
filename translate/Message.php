<?php

readonly class Message {
   public function __construct(public string $key,
                               public array  $params = []) {
   }
}