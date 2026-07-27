<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acervo Via Pública</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen flex flex-col">

    <header class="bg-indigo-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="?route=home" class="text-xl font-bold tracking-wide">Acervo Via Pública</a>
            <nav class="space-x-6">
                <a href="?route=authors" class="hover:text-indigo-200 font-medium transition-colors">Autores</a>
                <a href="?route=home" class="hover:text-indigo-200 font-medium transition-colors">Livros</a>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8 flex-1 w-full">
        <?php 
            if (isset($contentView) && file_exists($contentView)) {
                require_once $contentView;
            }
        ?>
    </main>

    <footer class="bg-gray-800 text-gray-400 text-center py-4 text-sm">
        Acervo Via Pública &copy; <?= date('Y') ?>
    </footer>
</body>

</html>