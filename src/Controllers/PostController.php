<?php

namespace Victus\ShoppingProducts\Controllers;

use Victus\ShoppingProducts\Models\Post;
use Victus\ShoppingProducts\Models\Chapter;
use Victus\ShoppingProducts\Models\ChapterDetail;

class PostController {

    private $post;
    private $chapter;
    private $chapterDetail;

    public function __construct(
        Post $post,
        Chapter $chapter,
        ChapterDetail $chapterDetail
    ) {
        $this->post = $post;
        $this->chapter = $chapter;
        $this->chapterDetail = $chapterDetail;
    }

    public function create()
    {
        session_start();

        if (!isset($_SESSION['user_id'])) {
            return ['status' => 'error', 'message' => 'کاربر وارد نشده است'];
        }

        $userId = $_SESSION['user_id'];

        $title       = $_POST['title'] ?? '';
        $category    = $_POST['category'] ?? '';
        $price       = $_POST['price'] ?? 0;
        $description = $_POST['description'] ?? '';

        if (!$title || !$category) {
            return ['status' => 'error', 'message' => 'عنوان و دسته‌بندی الزامی است'];
        }

        // تصویر پست
        if (!isset($_FILES['post_image'])) {
            return ['status' => 'error', 'message' => 'تصویر پست الزامی است'];
        }

        $file = $_FILES['post_image'];

        $uploadDir = $_ENV['POST_UPLOAD_PATH'];
        $fileName = time() . '_' . $file['name'];
        $fullPath = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            return ['status' => 'error', 'message' => 'خطا در آپلود تصویر'];
        }

        // ذخیره پست
        $postId = $this->post->create(
            $userId,
            $title,
            $category,
            $price,
            $description,
            'public/posts/' . $fileName
        );

        if (!$postId) {
            return ['status' => 'error', 'message' => 'خطا در ذخیره پست'];
        }

        // فصل‌ها (اختیاری)
        $chapters = isset($_POST['chapters'])
            ? json_decode($_POST['chapters'], true)
            : [];

        if (!empty($chapters)) {

            foreach ($chapters as $chapter) {

                if (empty($chapter['title'])) continue;

                $chapterId = $this->chapter->create(
                    $postId,
                    $chapter['title'],
                    $chapter['description'] ?? ''
                );

                // زیر فصل‌ها
                if (!empty($chapter['details'])) {

                    foreach ($chapter['details'] as $detail) {

                        if (empty($detail['title'])) continue;

                        $this->chapterDetail->create(
                            $chapterId,
                            $detail['title']
                        );
                    }
                }
            }
        }

        return ['status' => 'success', 'message' => 'پست با موفقیت ایجاد شد'];
    }
}