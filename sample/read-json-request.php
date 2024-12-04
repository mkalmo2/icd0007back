<?php

$jsonAsText = file_get_contents('php://input');

$item = json_decode($jsonAsText);

var_dump($item->text);
