<?php

namespace Victus\ShoppingProducts\Models;

use PDO;

class Chapter {

    private $conn;
    private $table = "chapters";

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function create($postId, $title, $description)
    {
        $query = "INSERT INTO {$this->table}
        (post_id, title, description)
        VALUES (:post_id, :title, :description)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':post_id', $postId);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':description', $description);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }
}