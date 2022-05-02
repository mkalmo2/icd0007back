<?php declare(strict_types=1);

require_once 'Item.php';

class ItemDao {

    public function insertItem(Item $item): Item {
        $conn = $this->getConnection();

        $stmt = $conn->prepare(
            'INSERT INTO items (text) VALUES (:text)');

        $stmt->bindValue(':text', $item->text);

        $stmt->execute();

        $item->id = $conn->lastInsertId();

        return $item;
    }

    public function deleteItem(string $id): void {
        $conn = $this->getConnection();

        $stmt = $conn->prepare(
            'DELETE from items WHERE id = :id');

        $stmt->bindValue(':id', $id);

        $stmt->execute();
    }

    public function fetchAllItems(): array {
        $conn = $this->getConnection();

        $stmt = $conn->prepare('SELECT id, text from items');

        $stmt->execute();

        return $this->mapToItemObjects($stmt);
    }

    private function mapToItemObjects(PDOStatement $stmt): array {
        $posts = [];
        foreach($stmt as $row) {
            $posts[] = new Item($row['id'], $row['text']);

        }

        return $posts;
    }

    private function getConnection(): PDO {
        return new PDO('sqlite:items.sqlite');
    }

}
