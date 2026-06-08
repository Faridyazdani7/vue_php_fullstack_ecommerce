<?php
namespace Victus\ShoppingProducts\Controllers;

use Victus\ShoppingProducts\Models\User;

class AuthController {

    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function register()
    {
        $username = $_POST['username'] ?? '';
        $email    = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$username || !$email || !$password) {
            return ['status' => 'error', 'message' => 'تمام فیلدها الزامی هستند'];
        }

        if (!isset($_FILES['profile_pic'])) {
            return ['status' => 'error', 'message' => 'عکس پروفایل الزامی است'];
        }

        $file = $_FILES['profile_pic'];

        $uploadDir = $_ENV['UPLOAD_PATH'];
        $fileName = time() . '_' . $file['name'];
        $fullPath = $uploadDir . $fileName;

        if (!move_uploaded_file($file['tmp_name'], $fullPath)) {
            return ['status' => 'error', 'message' => 'خطا در آپلود تصویر'];
        }

        $saved = $this->user->create(
            $username,
            $email,
            $password,
            'public/profile/' . $fileName
        );

        if ($saved) {
            return ['status' => 'success', 'message' => 'ثبت‌نام با موفقیت انجام شد'];
        }

        return ['status' => 'error', 'message' => 'خطا در ذخیره اطلاعات'];
    }

    public function login()
    {
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (!$email || !$password) {
            return ['status' => 'error', 'message' => 'ایمیل و رمز الزامی است'];
        }

        $user = $this->user->findByEmail($email);

        if (!$user) {
            return ['status' => 'error', 'message' => 'کاربر یافت نشد'];
        }

        if (!password_verify($password, $user['password'])) {
            return ['status' => 'error', 'message' => 'رمز اشتباه است'];
        }

        session_start();
        $_SESSION['user_id'] = $user['id'];

        return ['status' => 'success', 'message' => 'ورود موفقیت‌آمیز بود'];
    }
}
