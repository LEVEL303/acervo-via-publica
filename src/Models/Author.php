<?php

namespace src\Models;

use config\Database;
use PDO;

class Author 
{
    public static function create(string $name, string $biography, ?string $photoUrl): bool
    {
        $db = Database::getConnection();

        $query = "INSERT INTO authors (name, biography, photo_url) VALUES (:name, :biography, :photoUrl)";
       
        $stmt = $db->prepare($query);
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->bindValue(':biography', $biography, PDO::PARAM_STR);
        $stmt->bindValue(':photoUrl', $photoUrl, PDO::PARAM_STR);

        return $stmt->execute();
    }

    public static function findByName(string $name): array|false
    {
        $db = Database::getConnection();

        $query = "SELECT * FROM authors WHERE name = :name LIMIT 1";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetch();
    }

    public static function findById(int $id): array|false
    {
        $db = Database::getConnection();

        $query = "SELECT * FROM authors WHERE id = :id";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch();
    }

    public static function getGroup(array $authorIds): array
    {
        $db = Database::getConnection();

        $placeholders = implode(',', array_fill(0, count($authorIds), '?'));

        $query = "SELECT * FROM authors WHERE id IN ($placeholders)";

        $stmt = $db->prepare($query);
        $stmt->execute($authorIds);

        return $stmt->fetchAll();
    }

    public static function getAll(): array
    {
        $db = Database::getConnection();
        $query = "SELECT id, name FROM authors ORDER BY name ASC";
        return $db->query($query)->fetchAll();
    }

    public static function getPaginated(int $page = 1, int $perPage = 30, string $search = ''): array
    {
        $db = Database::getConnection();
        $offset = ($page - 1) * $perPage;

        $query = "SELECT a.*, COUNT(ab.book_id) AS total_books FROM authors a 
                  LEFT JOIN author_book ab ON a.id = ab.author_id";
        
        if (!empty($search)) {
            $query .= " WHERE a.name LIKE :search";
        }

        $query .= " GROUP BY a.id ORDER BY a.name ASC LIMIT :limit OFFSET :offset";

        $stmt = $db->prepare($query);
        if (!empty($search)) {
            $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function getTotalCount(string $search = ''): int
    {
        $db = Database::getConnection();
        $query = "SELECT COUNT(*) FROM authors";

        if (!empty($search)) {
            $query .= " WHERE name LIKE :search";
        }

        $stmt = $db->prepare($query);

        if (!empty($search)) {
            $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
        }

        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    public static function update(int $id, string $name, string $biography, ?string $photoUrl): bool
    {
        $db = Database::getConnection();

        $query = "UPDATE authors SET name = :name, biography = :biography, photo_url = :photoUrl WHERE id = :id";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':name', $name, PDO::PARAM_STR);
        $stmt->bindValue(':biography', $biography, PDO::PARAM_STR);
        $stmt->bindValue(':photoUrl', $photoUrl, PDO::PARAM_STR);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public static function delete(int $id): bool
    {
        $db = Database::getConnection();

        $query = "DELETE FROM authors WHERE id = :id";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        
        return $stmt->execute();
    }
}