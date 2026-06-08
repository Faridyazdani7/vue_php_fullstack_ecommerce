<?php
require_once '../vendor/autoload.php';

use Dotenv\Dotenv;
use Victus\ShoppingProducts\Database\Database;
use Victus\ShoppingProducts\Models\User;
use Victus\ShoppingProducts\Controllers\AuthController;

header("Content-Type: application/json");

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

$db = new Database();
$user = new User($db->connect());
$auth = new AuthController($user);

echo json_encode($auth->register());
