<?php declare(strict_types=1);

require_once 'ItemDao.php';
require_once 'Item.php';

$dao = new ItemDao();

$cmd = $_GET['cmd'] ?? '';

if ($cmd === 'find-items') {
    renderJsonAndExit($dao->fetchAllItems());
} else if ($cmd === 'delete-item') {
    $dao->deleteItem($_GET['id']);

    renderJsonAndExit('Deleted.');
} else if ($cmd === 'save-item') {
    $json = file_get_contents('php://input');

    $data = json_decode($json);

    $item = new Item('', $data->text);

    $dao->insertItem($item);

    renderJsonAndExit("Saved.");
} else {
    renderJsonAndExit("unknown command: " . $cmd);
}

function renderJsonAndExit($data) {
    header("Content-type: application/json");

    print json_encode($data);

    exit;
}