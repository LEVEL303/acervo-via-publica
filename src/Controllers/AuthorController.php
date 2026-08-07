<?php

namespace src\Controllers;

use src\Models\Author;

class AuthorController extends Controller
{
    public function create(): void
    {
        $this->requireAdmin();

        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $biography = trim($_POST['biography'] ?? '');
            $photoUrl = null;

            if (empty($name) || empty($biography)) {
                $error = "Por favor, preencha todos os campos obrigatórios.";
            } else {
                
                if (Author::findByName($name)) {
                    $error = "O autor informado já está cadastrado no sistema.";
                } else {

                    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                        $fileName = $_FILES['photo']['name'];
                        $fileTmpPath = $_FILES['photo']['tmp_name'];
                        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

                        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                        if (in_array($fileExtension, $allowedExtensions)) {
                            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                            $destPath = __DIR__ . '/../../public/uploads/' . $newFileName;

                            if (move_uploaded_file($fileTmpPath, $destPath)) {
                                $photoUrl = 'uploads/' . $newFileName;
                            } else {
                                $error = "Erro interno ao salvar a imagem.";
                            }

                        } else {
                            $error = "Formato de imagem inválido.";
                        } 
                    }

                    if (!$error && Author::create($name, $biography, $photoUrl)) {
                        $success = "Autor cadastrado com sucesso!";
                    } elseif (!$error) {
                        $error = "Erro interno ao salvar o autor.";
                    }
                }
            }
        }

        $contentView = __DIR__ . '/../Views/admin/authors.php';
        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function index(): void
    {
        $this->requireAdmin();

        $page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT) ?: 1;
        $search = trim($_GET['search'] ?? '');
        $perPage = 30;

        $authors = Author::getPaginated($page, $perPage, $search);
        $totalAuthors = Author::getTotalCount($search);
        $totalPages = (int) ceil($totalAuthors / $perPage);

        $contentView = __DIR__ . '/../Views/admin/authors.php';
        require_once __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function edit(): void
    {
        $this->requireAdmin();

        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: ?route=admin/authors');
            exit;
        }

        $author = Author::findById($id);
        if (!$author) {
            header('Location: ?route=admin/authors');
            exit;
        }

        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $biography = trim($_POST['biography'] ?? '');
            $photoUrl = $author['photo_url'];

            if (empty($name) || empty($biography)) {
                $error = "Por favor, preencha todos os campos obrigatórios.";
            } else {

                if ($name != $author['name'] && Author::findByName($name)) {
                    $error = "O nome informado já pertence a outro autor cadastrado no sistema.";
                } else {

                    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                        $fileName = $_FILES['photo']['name'];
                        $fileTmpPath = $_FILES['photo']['tmp_name'];
                        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
                        
                        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                        if (in_array($fileExtension, $allowedExtensions)) {
                            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                            $destPath = __DIR__ . '/../../public/uploads/' . $newFileName;

                            if (move_uploaded_file($fileTmpPath, $destPath)) {
                                
                                if (!empty($photoUrl) && file_exists(__DIR__ . '/../../public/' . $photoUrl)) {
                                    unlink(__DIR__ . '/../../public/' . $photoUrl);
                                }

                                $photoUrl = 'uploads/' . $newFileName;
                            } else {
                                $error = "Erro interno ao salvar a imagem.";
                            }
                        } else {
                            $error = "Formato de imagem inválido.";
                        }
                    }

                    if (!$error && Author::update($id, $name, $biography, $photoUrl)) {
                        $success = "Autor atualizado com sucesso!";
                        
                        $author['name'] = $name;
                        $author['biography'] = $biography;
                        $author['photo_url'] = $photoUrl; 
                    } elseif (!$error) {
                        $error = "Erro interno ao atualizar o autor.";
                    }
                }
            }
        }

        $contentView = __DIR__ . '/../Views/admin/authors.php';
        require_once  __DIR__ . '/../Views/admin/dashboard.php';
    }

    public function delete(): void
    {
        $this->requireAdmin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id) {
                $author = Author::findById($id); 

                if ($author) {
                    $photoUrl = $author['photo_url'];

                    if (Author::delete($id)) {

                        if (!empty($photoUrl) && file_exists(__DIR__ . '/../../public/' . $photoUrl)) {
                            unlink(__DIR__ . '/../../public/' . $photoUrl);
                        }

                        $_SESSION['success'] = "Autor excluído com sucesso!";
                    } else {
                        $_SESSION['error'] = "Erro interno ao excluir autor.";
                    }
                }
            }
        }

        header('Location: ?route=admin/authors');
        exit;
    }
}