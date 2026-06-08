<?php

namespace Victus\ShoppingProducts\Models;

use PDO;

class Post {

    private $conn;
    private $table = "posts";

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

        
    //از اینجا
    public function getAll() {
    $query = "SELECT * FROM {$this->table} ORDER BY id DESC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // تا اینجا

    public function create(
        $userId,
        $title,
        $category,
        $price,
        $description,
        $postImage
    ) {

        $query = "INSERT INTO {$this->table}
        (user_id, title, category, price, description, post_image)
        VALUES (:user_id, :title, :category, :price, :description, :post_image)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $userId);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':category', $category);
        $stmt->bindParam(':price', $price);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':post_image', $postImage);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }
}



