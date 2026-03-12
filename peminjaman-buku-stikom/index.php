<?php

session_start();

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Book.php';
require_once __DIR__ . '/models/Loan.php';
require_once __DIR__ . '/controllers/BookController.php';
require_once __DIR__ . '/controllers/LoanController.php';

try {
    $database = new Database();
    $db = $database->getConnection();
} catch (PDOException $exception) {
    exit('Koneksi database gagal: ' . htmlspecialchars($exception->getMessage()));
}

$module = $_GET['module'] ?? 'books';
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

switch ($module) {
    case 'loans':
        $controller = new LoanController($db);

        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'return':
                $controller->returnBook($id);
                break;
            default:
                $controller->index();
                break;
        }
        break;

    case 'books':
    default:
        $controller = new BookController($db);

        switch ($action) {
            case 'create':
                $controller->create();
                break;
            case 'store':
                $controller->store();
                break;
            case 'edit':
                $controller->edit($id);
                break;
            case 'update':
                $controller->update($id);
                break;
            case 'delete':
                $controller->delete($id);
                break;
            default:
                $controller->index();
                break;
        }
        break;
}
