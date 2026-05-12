<?php
require_once '../../src/Core/Database.php';
require_once '../../src/Services/LoanService.php';
require_once '../../src/Controllers/LoanController.php';

header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$userId = 1; // ID de usuario simulado por sesión

$db = Database::getInstance();
$service = new LoanService($db);
$controller = new LoanController($service);

$response = $controller->processScan($input ?: [], $userId);

echo json_encode($response);