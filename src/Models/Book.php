<?php

namespace src\Models;

use config\Database;
use Exception;
use PDO;

class Book
{
    public static function existsByTitleAndAuthors(string $title, array $authorIds): bool
    {
        if (empty($authorIds)) {
            return false;
        }

        $db = Database::getConnection();

        $placeholders = implode(',', array_fill(0, count($authorIds), '?'));

        $query = "SELECT b.id FROM books b
                  INNER JOIN author_book ab ON b.id = ab.book_id
                  WHERE b.title = ? AND ab.author_id IN ($placeholders)
                  GROUP BY b.id
                  HAVING COUNT(DISTINCT ab.author_id) = ?";
        
        $params = array_merge([$title], $authorIds, [count($authorIds)]);

        $stmt = $db->prepare($query);
        $stmt->execute($params);

        return (bool) $stmt->fetch();
    }

    public static function create(string $title, string $description, int $pagesNumber, string $coverImageUrl, string $fileUrl, array $authorIds): bool
    {
        $db = Database::getConnection();

        try {
            $db->beginTransaction();

            $queryBook = "INSERT INTO books (title, description, pages_number, cover_image_url, file_url)
                          VALUES (:title, :description, :pagesNumber, :coverImageUrl, :fileUrl)";
            
            $stmt = $db->prepare($queryBook);
            $stmt->bindValue(':title', $title, PDO::PARAM_STR);
            $stmt->bindValue(':description', $description, PDO::PARAM_STR);
            $stmt->bindValue(':pagesNumber', $pagesNumber, PDO::PARAM_INT);
            $stmt->bindValue(':coverImageUrl', $coverImageUrl, PDO::PARAM_STR);
            $stmt->bindValue(':fileUrl', $fileUrl, PDO::PARAM_STR);
            $stmt->execute();

            $bookId = $db->lastInsertId();

            $queryAuthor = "INSERT INTO author_book (author_id, book_id) VALUES (:authorId, :bookId)";

            $stmt = $db->prepare($queryAuthor);

            foreach ($authorIds as $authorId) {
                $stmt->bindValue(':authorId', (int) $authorId, PDO::PARAM_INT);
                $stmt->bindValue(':bookId', $bookId, PDO::PARAM_INT);
                $stmt->execute();
            }

            $db->commit();
            return true;

        } catch (Exception $e) {
            $db->rollBack();
            return false;
        }
    }

    public static function getByAuthorId(int $authorId): array
    {
        $db = Database::getConnection();

        $query = "SELECT b.id, b.title, b.cover_image_url FROM books b
                  INNER JOIN author_book ab ON b.id = ab.book_id
                  WHERE ab.author_id = :authorId
                  ORDER BY b.title ASC";

        $stmt = $db->prepare($query);
        $stmt->bindValue(':authorId', $authorId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }
}
