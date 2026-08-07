<?php

namespace src\Controllers;

use src\Models\Author;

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
}