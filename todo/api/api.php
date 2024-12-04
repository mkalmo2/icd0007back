<?php declare(strict_types=1);

require_once 'ItemDao.php';

$dao = new ItemDao();

$cmd = $_GET['cmd'] ?? '';

if ($cmd === 'find-items') {

    header("Content-type: application/json");

    print json_encode($dao->fetchAllItems());

} else if ($cmd === 'delete-item') {

    throw new Error('not implemented yet');

} else {
    print('unknown command: ' . $cmd);
}
