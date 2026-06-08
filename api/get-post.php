<?php


require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Victus\ShoppingProducts\Database\Database;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
header("Content-Type: application/json");

$db = (new Database())->connect();
$baseUrl = $_ENV['BASE_URL'] ?? 'http://localhost/shopping-products/';

$postId = $_GET['id'] ?? 0;

if (!$postId) {
    echo json_encode(['error' => 'شناسه پست الزامی است']);
    exit;
}

// 1. دریافت اطلاعات اصلی پست و نویسنده
$query = "
    SELECT 
        p.id, p.title, p.category, p.price, 
        p.description, p.post_image,
        u.username, u.profile_img
    FROM posts p
    INNER JOIN users u ON p.user_id = u.id
    WHERE p.id = :id
";

$stmt = $db->prepare($query);
$stmt->execute([':id' => $postId]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    echo json_encode(['error' => 'پست یافت نشد']);
    exit;
}

// 2. دریافت فصل‌های این پست
$chaptersQuery = "
    SELECT id, title, description
    FROM chapters
    WHERE post_id = :post_id
    ORDER BY id ASC
";

$stmt = $db->prepare($chaptersQuery);
$stmt->execute([':post_id' => $postId]);
$chapters = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. برای هر فصل، زیرفصل‌های آن را دریافت کنید
foreach ($chapters as &$chapter) {
    $detailsQuery = "
        SELECT id, title
        FROM chapter_details
        WHERE chapter_id = :chapter_id
        ORDER BY id ASC
    ";
    
    $stmt = $db->prepare($detailsQuery);
    $stmt->execute([':chapter_id' => $chapter['id']]);
    $chapter['details'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 4. اضافه کردن مسیر کامل به تصاویر
$post['post_image'] = $baseUrl . $post['post_image'];
$post['profile_img'] = $baseUrl . $post['profile_img'];

// 5. خروجی نهایی
echo json_encode([
    'post' => $post,
    'chapters' => $chapters
]);