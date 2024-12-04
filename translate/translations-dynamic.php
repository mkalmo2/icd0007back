<?php

require_once './Message.php';
require_once './functions.php';

$latte = getLatteEngine();

$messages = [
    new Message('MESSAGE_C2F', [20, 68]),
    new Message('ERROR_NAN'),
];

$data = ['messages' => $messages];

$latte->render('tpl-dynamic.latte', $data);


