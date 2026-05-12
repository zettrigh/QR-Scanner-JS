<?php
require_once __DIR__ . '/../Services/LoanService.php';

class LoanController {
    private $loanService;

    public function __construct(LoanService $loanService) {
        $this->loanService = $loanService;
    }

    public function processScan(array $requestData, int $userId): array {
        $qrCode = $requestData['qr_code'] ?? '';

        if (empty($qrCode)) {
            return ['success' => false, 'message' => 'Código no detectado'];
        }

        if ($this->loanService->processScan($qrCode, $userId)) {
            return ['success' => true, 'message' => 'Préstamo registrado exitosamente'];
        }

        return ['success' => false, 'message' => 'Libro no disponible o inválido'];
    }
}
