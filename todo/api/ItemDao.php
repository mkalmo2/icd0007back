<?php declare(strict_types=1);

require_once 'Item.php';

class ItemDao {

    public function addItem(Item $item): Item {
        $conn = $this->getConnection();

        $stmt = $conn->prepare(
            'INSERT INTO items (text, done) VALUES (:text, :done)');

        $stmt->execute([':text' => $item->text,
                        ':done' => $item->done]);

        $item->id = $conn->lastInsertId();

        return $item;
    }

    public function deleteItem(string $id): void {
        $conn = $this->getConnection();

        $stmt = $conn->prepare(
            'DELETE from items WHERE id = :id');

        $stmt->execute([':id' => $id]);
    }

    public function markAsDone(string $id): void {
        $conn = $this->getConnection();

        $stmt = $conn->prepare(
            'UPDATE items SET done = 1 WHERE id = :id');

        $stmt->execute([':id' => $id]);
    }

    public function fetchAllItems(): array {
        $conn = $this->getConnection();

        $stmt = $conn->prepare('SELECT id, text, done from items order by id desc');

        $stmt->execute();

        return $this->mapToItemObjects($stmt);
    }

    private function mapToItemObjects(PDOStatement $stmt): array {
        $posts = [];
        foreach ($stmt as $row) {
            $posts[] = new Item(strval($row['id']), $row['text'], intval($row['done']));

        }

        return $posts;
    }

    private function getConnection(): PDO {
        return new PDO('sqlite:items.sqlite');
    }

}
