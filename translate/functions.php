<?php

require_once '../vendor/autoload.php';
require_once './MessageStore.php';

use Latte\Essential\TranslatorExtension;

function getLatteEngine(): Latte\Engine {

    $latte = new Latte\Engine;

    $store = new MessageStore('messages', 'et');

    $extension = new TranslatorExtension(
        $store->translate(...)
    );

    $latte->addExtension($extension);

    return $latte;
}
