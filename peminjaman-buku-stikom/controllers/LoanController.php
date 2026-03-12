<?php

class LoanController
{
    private Loan $loanModel;
    private Book $bookModel;

    public function __construct(PDO $db)
    {
        $this->loanModel = new Loan($db);
        $this->bookModel = new Book($db);
    }

    public function index(): void
    {
        $loans = $this->loanModel->getAll();
        require __DIR__ . '/../views/loans/list.php';
    }

    public function create(): void
    {
        $books = $this->bookModel->getAll();
        require __DIR__ . '/../views/loans/form.php';
    }

    public function store(): void
    {
        $data = [
            'book_id' => (int) ($_POST['book_id'] ?? 0),
            'borrower_name' => trim($_POST['borrower_name'] ?? ''),
            'loan_date' => trim($_POST['loan_date'] ?? ''),
        ];

        if ($data['book_id'] <= 0 || $data['borrower_name'] === '' || $data['loan_date'] === '') {
            $_SESSION['error'] = 'Semua field peminjaman wajib diisi.';
            header('Location: index.php?module=loans&action=create');
            exit;
        }

        if ($this->loanModel->hasActiveLoan($data['book_id'])) {
            $_SESSION['error'] = 'Buku sedang dipinjam dan belum dikembalikan.';
            header('Location: index.php?module=loans&action=create');
            exit;
        }

        $this->loanModel->create($data);
        $_SESSION['success'] = 'Data peminjaman berhasil ditambahkan.';
        header('Location: index.php?module=loans');
        exit;
    }

    public function returnBook(int $id): void
    {
        $this->loanModel->markReturned($id);
        $_SESSION['success'] = 'Buku berhasil ditandai sebagai sudah dikembalikan.';
        header('Location: index.php?module=loans');
        exit;
    }
}
