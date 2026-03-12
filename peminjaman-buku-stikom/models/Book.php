<?php

class Book
{
    // ini adalah class book
    private PDO $conn;
    private string $table = 'books';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }
// ini fungsi untuk mengambil semua buku
    public function getAll(): array
    {
        $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->conn->query($query);

        return $stmt->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        $book = $stmt->fetch();

        return $book ?: null;
    }

    public function create(array $data): bool
    {
        $query = "INSERT INTO {$this->table} (title, author, year, image) VALUES (:title, :author, :year, :image)";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'title' => $data['title'],
            'author' => $data['author'],
            'year' => $data['year'],
            'image' => $data['image'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $query = "UPDATE {$this->table} SET title = :title, author = :author, year = :year, image = :image WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'author' => $data['author'],
            'year' => $data['year'],
            'image' => $data['image'],
        ]);
    }

    public function delete(int $id): bool
    {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute(['id' => $id]);
    }
}
