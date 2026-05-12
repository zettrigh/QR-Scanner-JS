<?php
class BookController {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAvailableBooks(): array {
        try {
            // Se asume que la tabla 'books' tiene id, title, author, qr_token y status
            $stmt = $this->db->query("SELECT id, title, author, qr_token FROM books WHERE status = 'available'");
            $books = $stmt->fetchAll();
            return ['success' => true, 'data' => $books];
        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Error al obtener los libros: ' . $e->getMessage()];
        }
    }
}
