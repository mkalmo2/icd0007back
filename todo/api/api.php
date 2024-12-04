<?php declare(strict_types=1);

require_once 'ItemDao.php';

$dao = new ItemDao();

$cmd = $_GET['cmd'] ?? '';

if ($cmd === 'find-items') {

    header("Content-type: application/json");

    print json_encode($dao->fetchAllItems());

} else if ($cmd === 'delete-item') {

    $id = $_GET['id'];

    $dao->deleteItem($id);

    header("Content-type: application/json");

    print json_encode("deleted");

}  else if ($cmd === 'mark-as-done') {

    $id = $_GET['id'];

    $dao->markAsDone($id);

    header("Content-type: application/json");

    print json_encode("marked as done");

} else if ($cmd === 'add-item') {

    $jsonAsText = file_get_contents('php://input');

    $object = json_decode($jsonAsText);

    $dao->addItem(new Item(null, $object->text, 0));

    header("Content-type: application/json");

    print json_encode("inserted");

} else {
    throw new Error('unknown command ' . $cmd);
}
