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
        $perPage = 30;

        $authors = Author::getPaginated($page, $perPage);
        $totalAuthors = Author::getTotalCount();
        $totalPages = (int) ceil($totalAuthors / $perPage);

        $contentView = __DIR__ . '/../Views/public/authors_list.php';
        require_once __DIR__ . '/../Views/public/home.php';
    }
}