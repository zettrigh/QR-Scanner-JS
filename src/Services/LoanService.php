<?php
class LoanService {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // Valida y registra el préstamo cumpliendo con la lógica de negocio
    public function processScan(string $qrCode, int $userId): bool {
        $stmt = $this->db->prepare("SELECT id, status FROM books WHERE qr_token = ?");
        $stmt->execute([$qrCode]);
        $book = $stmt->fetch();

        if (!$book || $book['status'] !== 'available') {
            return false;
        }

        $this->db->beginTransaction();
        try {
            // Registra el movimiento en la tabla de préstamos
            $ins = $this->db->prepare("INSERT INTO loans (book_id, user_id) VALUES (?, ?)");
            $ins->execute([$book['id'], $userId]);

            // Actualiza el estado del libro (S de SOLID: una sola responsabilidad)
            $upd = $this->db->prepare("UPDATE books SET status = 'loaned' WHERE id = ?");
            $upd->execute([$book['id']]);

            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollBack();
            return false;
        }
    }
}