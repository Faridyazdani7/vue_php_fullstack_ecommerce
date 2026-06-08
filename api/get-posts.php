<?php
require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use Victus\ShoppingProducts\Database\Database;
use Victus\ShoppingProducts\Models\Post;
use Victus\ShoppingProducts\Models\User;

// تنظیمات اولیه
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();
header("Content-Type: application/json");

// اتصال به دیتابیس
$db = (new Database())->connect();

// مدل‌ها
$postModel = new Post($db);
$userModel = new User($db);

// دریافت همه پست‌ها
$posts = $postModel->getAll(); // فرض بر این است که متدی به نام getAll در مدل Post وجود دارد

// پردازش داده‌ها برای اضافه کردن نام کاربر و عکس پروفایل
$formattedPosts = [];

if ($posts) {
    foreach ($posts as $post) {
        $userId = $post['user_id'];
        
        // دریافت اطلاعات کاربر مربوط به این پست
        $user = $userModel->findById($userId);
        
        $formattedPosts[] = [
            'id' => $post['id'],
            'title' => $post['title'],
            'category' => $post['category'],
            'price' => $post['price'],
            'description' => $post['description'],
            'post_image' => $post['post_image'],
            'username' => $user['username'] ?? 'Unknown',
            'profile_img' => $user['profile_img'] ?? 'default-profile.png'
        ];
    }
}

echo json_encode(['posts' => $formattedPosts]);

