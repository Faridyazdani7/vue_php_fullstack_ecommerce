<?php

namespace Victus\ShoppingProducts\Models;

use PDO;

class ChapterDetail {

    private $conn;
    private $table = "chapter_details";

    public function __construct(PDO $db)
    {
        $this->conn = $db;
    }

    public function create($chapterId, $title)
    {
        $query = "INSERT INTO {$this->table}
        (chapter_id, title)
        VALUES (:chapter_id, :title)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':chapter_id', $chapterId);
        $stmt->bindParam(':title', $title);

        return $stmt->execute();
    }

    public function getByChapterId($chapterId)
    {
        $query = "SELECT * FROM {$this->table} WHERE chapter_id = :chapter_id ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':chapter_id', $chapterId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}