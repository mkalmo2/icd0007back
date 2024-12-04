<?php

require_once './functions.php';

$latte = getLatteEngine();

$latte->render('tpl-static.latte', []);
