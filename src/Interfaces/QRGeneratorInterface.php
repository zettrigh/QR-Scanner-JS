<?php
// Define el contrato para la generación de QR (D de SOLID)
interface QRGeneratorInterface {
    public function render(string $content): string;
}