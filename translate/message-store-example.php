<?php

require_once 'MessageStore.php';

$store = new MessageStore('messages', 'et');

print $store->translate('BUTTON_CALCULATE') . PHP_EOL;

$store->switchLanguage('en');

print $store->translate('BUTTON_CALCULATE') . PHP_EOL;
print $store->translate('MESSAGE_C2F', [20, 68]) . PHP_EOL;
