<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Acervo Via Pública</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col">

    <header class="bg-indigo-900 text-white shadow-md">
        <nav class="p-4">
            <div class="w-full mx-auto flex justify-between items-center">
                <h1 class="text-xl font-bold">Acervo Via Pública — Admin</h1>
                
                <div class="flex items-center space-x-4">
                    <div>
                        <?= htmlspecialchars($_SESSION['admin_name'] ?? '') ?>
                    </div>

                    <a href="?route=logout" 
                    onclick="return confirm('Deseja realmente sair do painel administrativo?');" 
                    class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded text-sm font-medium transition-colors">
                        Sair do Painel
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <div class="flex flex-1">
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col p-4 space-y-2 shadow-inner">
            <span class="text-xs font-semibold text-slate-500 uppercase px-3 mb-2">Gerenciamento</span>
            <a href="?route=admin/authors" class="flex items-center px-3 py-2 rounded-md hover:bg-slate-800 hover:text-white transition-colors">Autores</a>
            <a href="?route=admin/books" class="flex items-center px-3 py-2 rounded-md hover:bg-slate-800 hover:text-white transition-colors">Livros</a>
        </aside>

        <main class="flex-1 p-8">
            <?php 
                $success = $success ?? $_SESSION['success'] ?? null;
                $error = $error ?? $_SESSION['error'] ?? null;

                unset($_SESSION['success'], $_SESSION['error']);
            ?>
            <?php if (isset($success)): ?>
                <div id="success-alert" class="flex mb-5 items-center justify-between rounded-lg border border-green-300 bg-green-100 px-4 py-3 text-green-800">
                    <span><?= $success ?></span>
                    <button type="button" class="ml-4 text-green-700 hover:text-green-900" onclick="document.getElementById('success-alert').remove()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            <?php elseif (isset($error)): ?>
                <div id="error-alert" class="flex mb-5 items-center justify-between rounded-lg border border-red-300 bg-red-100 px-4 py-3 text-red-800">
                    <span><?= $error ?></span>
                    <button type="button" class="ml-4 text-red-700 hover:text-red-900" onclick="document.getElementById('error-alert').remove()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php 
                if (isset($contentView) && file_exists($contentView)) {
                    require_once $contentView;
                }
            ?> 
        </main>
    </div>
</body>

</html>