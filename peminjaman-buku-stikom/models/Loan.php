<?php

class Loan
{
    private PDO $conn;
    private string $table = 'loans';

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function getAll(): array
    {
        $query = "SELECT loans.*, books.title, books.image
                  FROM {$this->table} loans
                  INNER JOIN books ON books.id = loans.book_id
                  ORDER BY loans.id DESC";
        $stmt = $this->conn->query($query);

        return $stmt->fetchAll();
    }

    public function create(array $data): bool
    {
        $query = "INSERT INTO {$this->table} (book_id, borrower_name, loan_date, return_date, status)
                  VALUES (:book_id, :borrower_name, :loan_date, :return_date, :status)";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'book_id' => $data['book_id'],
            'borrower_name' => $data['borrower_name'],
            'loan_date' => $data['loan_date'],
            'return_date' => null,
            'status' => 'borrowed',
        ]);
    }

    public function markReturned(int $id): bool
    {
        $query = "UPDATE {$this->table}
                  SET return_date = :return_date, status = :status
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            'id' => $id,
            'return_date' => date('Y-m-d'),
            'status' => 'returned',
        ]);
    }

    public function hasActiveLoan(int $bookId): bool
    {
        $query = "SELECT COUNT(*) FROM {$this->table} WHERE book_id = :book_id AND status = :status";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            'book_id' => $bookId,
            'status' => 'borrowed',
        ]);

        return (int) $stmt->fetchColumn() > 0;
    }
}
