<?php

class BookController
{
    private Book $bookModel;
    private string $uploadDir;

    public function __construct(PDO $db)
    {
        $this->bookModel = new Book($db);
        $this->uploadDir = __DIR__ . '/../uploads/books/';
    }

    public function index(): void
    {
        $books = $this->bookModel->getAll();
        require __DIR__ . '/../views/books/list.php';
    }

    public function create(): void
    {
        $book = null;
        $formAction = 'index.php?module=books&action=store';
        $pageTitle = 'Tambah Buku';
        require __DIR__ . '/../views/books/form.php';
    }

    public function store(): void
    {
        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'author' => trim($_POST['author'] ?? ''),
            'year' => trim($_POST['year'] ?? ''),
            'image' => null,
        ];

        if ($data['title'] === '' || $data['author'] === '' || $data['year'] === '') {
            $_SESSION['error'] = 'Semua field buku wajib diisi.';
            header('Location: index.php?module=books&action=create');
            exit;
        }

        $uploadResult = $this->handleImageUpload();

        if (isset($uploadResult['error'])) {
            $_SESSION['error'] = $uploadResult['error'];
            header('Location: index.php?module=books&action=create');
            exit;
        }

        $data['image'] = $uploadResult['path'] ?? null;
        $this->bookModel->create($data);
        $_SESSION['success'] = 'Data buku berhasil ditambahkan.';
        header('Location: index.php?module=books');
        exit;
    }

    public function edit(int $id): void
    {
        $book = $this->bookModel->getById($id);

        if (!$book) {
            $_SESSION['error'] = 'Data buku tidak ditemukan.';
            header('Location: index.php?module=books');
            exit;
        }

        $formAction = 'index.php?module=books&action=update&id=' . $id;
        $pageTitle = 'Edit Buku';
        require __DIR__ . '/../views/books/form.php';
    }

    public function update(int $id): void
    {
        $book = $this->bookModel->getById($id);

        if (!$book) {
            $_SESSION['error'] = 'Data buku tidak ditemukan.';
            header('Location: index.php?module=books');
            exit;
        }

        $data = [
            'title' => trim($_POST['title'] ?? ''),
            'author' => trim($_POST['author'] ?? ''),
            'year' => trim($_POST['year'] ?? ''),
            'image' => $book['image'] ?? null,
        ];

        if ($data['title'] === '' || $data['author'] === '' || $data['year'] === '') {
            $_SESSION['error'] = 'Semua field buku wajib diisi.';
            header('Location: index.php?module=books&action=edit&id=' . $id);
            exit;
        }

        $uploadResult = $this->handleImageUpload();

        if (isset($uploadResult['error'])) {
            $_SESSION['error'] = $uploadResult['error'];
            header('Location: index.php?module=books&action=edit&id=' . $id);
            exit;
        }

        if (!empty($_POST['remove_image'])) {
            $this->deleteImageFile($book['image'] ?? null);
            $data['image'] = null;
        }

        if (!empty($uploadResult['path'])) {
            $this->deleteImageFile($book['image'] ?? null);
            $data['image'] = $uploadResult['path'];
        }

        $this->bookModel->update($id, $data);
        $_SESSION['success'] = 'Data buku berhasil diperbarui.';
        header('Location: index.php?module=books');
        exit;
    }

    public function delete(int $id): void
    {
        $book = $this->bookModel->getById($id);

        try {
            $this->bookModel->delete($id);
            $this->deleteImageFile($book['image'] ?? null);
            $_SESSION['success'] = 'Data buku berhasil dihapus.';
        } catch (PDOException $exception) {
            $_SESSION['error'] = 'Buku tidak dapat dihapus karena masih terkait dengan data peminjaman.';
        }

        header('Location: index.php?module=books');
        exit;
    }

    private function handleImageUpload(): array
    {
        if (!isset($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            return ['path' => null];
        }

        if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return ['error' => 'Upload gambar gagal. Silakan coba lagi.'];
        }

        $allowedMimeTypes = [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($fileInfo, $_FILES['image']['tmp_name']);
        finfo_close($fileInfo);

        if (!isset($allowedMimeTypes[$mimeType])) {
            return ['error' => 'Format gambar harus JPG, PNG, atau WEBP.'];
        }

        if ($_FILES['image']['size'] > 2 * 1024 * 1024) {
            return ['error' => 'Ukuran gambar maksimal 2MB.'];
        }

        if (!is_dir($this->uploadDir) && !mkdir($this->uploadDir, 0755, true) && !is_dir($this->uploadDir)) {
            return ['error' => 'Folder upload gambar tidak dapat dibuat.'];
        }

        $filename = uniqid('book_', true) . '.' . $allowedMimeTypes[$mimeType];
        $destination = $this->uploadDir . $filename;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            return ['error' => 'Gambar gagal disimpan ke server.'];
        }

        return ['path' => 'uploads/books/' . $filename];
    }

    private function deleteImageFile(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $fullPath = __DIR__ . '/../' . ltrim($relativePath, '/');

        if (is_file($fullPath)) {
            unlink($fullPath);
        }
    }
}
