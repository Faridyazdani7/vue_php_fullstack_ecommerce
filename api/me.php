<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Victus\ShoppingProducts\Database\Database;
use Victus\ShoppingProducts\Models\User;

header("Content-Type: application/json");

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$db = (new Database())->connect();
$userModel = new User($db);

session_start();
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['user' => null]);
    exit;
}

$user = $userModel->findById($_SESSION['user_id']);
if ($user) {
    unset($user['password']);
    echo json_encode(['user' => $user]);
    exit;
}

echo json_encode(['user' => null]);
