<?php
namespace Victus\ShoppingProducts\Models;

use PDO;

class User {

    private $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create($username, $email, $password, $imagePath)
    {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare("
            INSERT INTO users (username, email, password, profile_img)
            VALUES (?, ?, ?, ?)
        ");

        return $stmt->execute([$username, $email, $hashed, $imagePath]);
    }

    public function findByEmail($email)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function findById($id)
    {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
