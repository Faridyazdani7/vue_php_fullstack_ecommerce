<?php



require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Victus\ShoppingProducts\Database\Database;
use Victus\ShoppingProducts\Models\Post;
use Victus\ShoppingProducts\Models\Chapter;
use Victus\ShoppingProducts\Models\ChapterDetail;
use Victus\ShoppingProducts\Controllers\PostController;


//  CORS


header("Content-Type: application/json");


//  Load .env


$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();


//  Database Connection


$db = (new Database())->connect();


//  Models


$postModel = new Post($db);
$chapterModel = new Chapter($db);
$detailModel = new ChapterDetail($db);


//  Controller


$controller = new PostController(
    $postModel,
    $chapterModel,
    $detailModel
);

$response = $controller->create();

echo json_encode($response);