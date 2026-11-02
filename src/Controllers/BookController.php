<?php

namespace src\Controllers;

use src\Models\Book;
use src\Models\Author;

class BookController extends Controller
{
    public function create(): void
    {
        $this->requireAdmin();

        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $pagesNumber = filter_input(INPUT_POST, 'pages_number', FILTER_VALIDATE_INT);
            $authorIds = $_POST['authors'] ?? [];
            $coverImageUrl = null;
            $fileUrl = null;

            if (empty($title) || empty($description) || !$pagesNumber || empty($authorIds)) {
                $error = "Por favor, preencha todos os campos obrigatórios.";
            } elseif (count(Author::getGroup($authorIds)) !== count($authorIds)) {
                $error = "Autor(es) informado(s) não encontrado(s).";
            } elseif (Book::existsByTitleAndAuthors($title, $authorIds)) {
                $error = "Este livro com este(s) mesmo(s) autor(es) já está cadastrado no sistema.";
            } else {

                if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                    $coverImageName = $_FILES['cover_image']['name'];
                    $coverImageTmpPath = $_FILES['cover_image']['tmp_name'];
                    $coverImageExtension = strtolower(pathinfo($coverImageName, PATHINFO_EXTENSION));

                    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                    if (in_array($coverImageExtension, $allowedExtensions)) {
                        $newCoverImageName = md5(time() . $coverImageName) . '.' . $coverImageExtension;
                        $destPath = __DIR__ . '/../../public/uploads/covers/' . $newCoverImageName;

                        if (move_uploaded_file($coverImageTmpPath, $destPath)) {
                            $coverImageUrl = 'uploads/covers/' . $newCoverImageName;
                        } else {
                            $error = "Erro interno ao salvar a imagem da capa.";
                        }

                    } else {
                        $error = "Formato de imagem da capa inválido.";
                    }

                } else {
                    $error = "A imagem da capa é obrigatória.";
                }

                if (!$error && isset($_FILES['book_file']) && $_FILES['book_file']['error'] === UPLOAD_ERR_OK) {
                    $bookFileName = $_FILES['book_file']['name'];
                    $bookFileTmpPath = $_FILES['book_file']['tmp_name'];
                    $bookFileExtension = strtolower(pathinfo($bookFileName, PATHINFO_EXTENSION));

                    $allowedExtensions = ['pdf', 'epub'];

                    if (in_array($bookFileExtension, $allowedExtensions)) {
                        $newBookFileName = md5(time() . $bookFileName) . '.' . $bookFileExtension;
                        $destPath = __DIR__ . '/../../public/uploads/books/' . $newBookFileName;

                        if (move_uploaded_file($bookFileTmpPath, $destPath)) {
                            $fileUrl = 'uploads/books/' . $newBookFileName;
                        } else {
                            $error = "Erro interno ao salvar o arquivo do livro.";
                        }

                    } else {
                        $error = "Formato de arquivo do livro inválido.";
                    }

                } elseif (!$error) {
                    $error = "O arquivo do livro é obrigatório.";
                }

                if (!$error && Book::create($title, $description, $pagesNumber, $coverImageUrl, $fileUrl, $authorIds)) {
                    $success = "Livro cadastrado com sucesso!";                
                } elseif (!$error) {
                    $error = "Erro interno ao salvar o livro.";
                    
                    if ($coverImageUrl && file_exists(__DIR__ . '/../../public/' . $coverImageUrl)) {
                        unlink(__DIR__ . '/../../public/' . $coverImageUrl);
                    }

                    if ($fileUrl && file_exists(__DIR__ . '/../../public/' . $fileUrl)) {
                        unlink(__DIR__ . '/../../public/' . $fileUrl);
                    }

                } else {
                    if ($coverImageUrl && file_exists(__DIR__ . '/../../public/' . $coverImageUrl)) {
                        unlink(__DIR__ . '/../../public/' . $coverImageUrl);                   
                    }
                }
            }
        }

        $authorsList = Author::getAll();
        $contentView = __DIR__ . '/../Views/admin/books.php';
        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }
}
