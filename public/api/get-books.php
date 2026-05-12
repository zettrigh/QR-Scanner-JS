<?php
require_once '../../src/Core/Database.php';
require_once '../../src/Controllers/BookController.php';

header('Content-Type: application/json');

$db = Database::getInstance();
$controller = new BookController($db);

$response = $controller->getAvailableBooks();

echo json_encode($response);
