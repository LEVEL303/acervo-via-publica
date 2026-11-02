<?php 
    $action = $_GET['action'] ?? 'list';
    if ($action === 'list'): 
?>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Livros</h2>
            <a href="?route=admin/books/create&action=create" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow transition-colors">
                Cadastrar Livro
            </a>
        </div>

        <div class="border-4 border-dashed border-gray-200 rounded-lg h-48 flex items-center justify-center text-gray-400">
            Listagem de livros.
        </div>
    </div>

<?php elseif ($action === 'create' && isset($authorsList)): ?>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Cadastrar Livro</h2>

        <form action="?route=admin/books/create&action=create" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700">Título do Livro</label>
                <input type="text" name="title" id="title" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>

            <div>
                <label for="authors" class="block text-sm font-medium text-gray-700 mb-1">Autor(es)</label>
                <select name="authors[]" id="authors" multiple required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm h-32">
                    <?php foreach ($authorsList as $authorItem): ?>
                        <option value="<?= $authorItem['id'] ?>">
                            <?= htmlspecialchars($authorItem['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="text-xs text-gray-500">Mantenha pressionado Ctrl (ou Cmd no Mac) para selecionar múltiplos autores.</span>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-gray-700">Descrição / Sinopse</label>
                <textarea name="description" id="description" rows="4" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
            </div>

            <div>
                <label for="pages_number" class="block text-sm font-medium text-gray-700">Número de Páginas</label>
                <input type="number" name="pages_number" id="pages_number" min="1" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>

            <div>
                <label for="cover_image" class="block text-sm font-medium text-gray-700">Foto da Capa</label>
                <input type="file" name="cover_image" id="cover_image" accept="image/*" required class="mt-1 block w-fit text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div>
                <label for="book_file" class="block text-sm font-medium text-gray-700">Arquivo do Livro (PDF ou EPUB, max: 10MB)</label>
                <input type="file" name="book_file" id="book_file" accept="application/pdf,application/epub+zip" required class="mt-1 block w-fit text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="?route=admin/books" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancelar</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">Salvar</button>
            </div>
        </form>
    </div>
<?php endif; ?>