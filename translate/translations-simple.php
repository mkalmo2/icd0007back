<?php

require_once './functions.php';

$latte = getLatteEngine();

$data = [
    'TITLE' => 'Temperatuuri kalkulaator',
    'TITLE_C2F' => 'Celsiusest Fahrenheiti',
    'TITLE_F2C' => 'Fahrenheitist Celsiusesse'
];

$latte->render('tpl-simple.latte', $data);
