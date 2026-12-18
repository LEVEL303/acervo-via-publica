<?php

namespace src\Controllers;

use src\Models\Author;
use src\Models\Book;

class HomeController
{
    public function index(): void
    {
        $contentView = __DIR__ . '/../Views/public/books_list.php';
        require_once __DIR__ . '/../Views/public/home.php';
    }

    public function authors(): void
    {
        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
        $search = trim($_GET['search'] ?? '');
        $perPage = 30;

        $authors = Author::getPaginated($page, $perPage, $search);
        $totalAuthors = Author::getTotalCount($search);
        $totalPages = (int) ceil($totalAuthors / $perPage);

        $contentView = __DIR__ . '/../Views/public/authors_list.php';
        require_once __DIR__ . '/../Views/public/home.php';
    }

    public function author(): void
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: ?route=authors');
            exit;
        }

        $author = Author::findById($id);
        if (!$author) {
            header('Location: ?route=authors');
            exit;
        }

        $books = Book::getByAuthorId($id);
        $totalBooks = count($books);

        $contentView = __DIR__ . '/../Views/public/author_details.php';
        require_once __DIR__ . '/../Views/public/home.php';
    }
}
