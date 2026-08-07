<?php 
    $action = $_GET['action'] ?? 'list';
    if ($action === 'list'): 
?>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">Autores</h2>

            <form action="index.php" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="hidden" name="route" value="admin/authors">
                <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar autor por nome..." class="px-3 py-1.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 w-full sm:w-64">
                <button type="submit" class="bg-gray-800 hover:bg-gray-900 text-white px-3 py-1.5 rounded-md text-sm font-medium transition-colors">
                    Buscar
                </button>
                <?php if (!empty($search)): ?>
                    <a href="?route=admin/authors" class="text-xs text-gray-500 hover:text-gray-700 underline">Limpar</a>
                <?php endif; ?>
            </form>

            <a href="?route=admin/authors/create&action=create" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium shadow transition-colors">
                Cadastrar Autor
            </a>
        </div>

        <?php if (empty($authors)): ?>
            <p class="col-span-full text-center text-gray-500 py-8">Nenhum autor encontrado.</p>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                            <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Livros Cadastrados</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($authors as $author): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    <?= htmlspecialchars($author['name']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                                    <?= htmlspecialchars($author['total_books']) ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    <button type="button" 
                                            onclick="openAuthorModal(
                                                '<?= htmlspecialchars(addslashes($author['name'])) ?>', 
                                                '<?= htmlspecialchars(addslashes($author['biography'])) ?>', 
                                                '<?= htmlspecialchars($author['photo_url'] ?? '') ?>'
                                            )" 
                                            class="text-indigo-600 hover:text-indigo-900">
                                        Ver mais
                                    </button>
                                    <a href="?route=admin/authors/edit&action=edit&id=<?= $author['id'] ?>" class="text-amber-600 hover:text-amber-900">Editar</a>
                                    <button type="button" 
                                            onclick="openDeleteModal(<?= $author['id'] ?>, '<?= htmlspecialchars(addslashes($author['name'])) ?>')" 
                                            class="text-red-600 hover:text-red-900">
                                        Excluir
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (isset($page) && isset($totalPages) && $totalPages > 1): ?>
            <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-200">
                <span class="text-sm text-gray-600">Página <?= $page . ' de ' . max(1, $totalPages) ?></span>
                <div class="space-x-2">
                    <?php $searchQuery = !empty($search) ? '&search=' . urlencode($search) : ''; ?>
                    <a href="?route=admin/authors&page=<?= max(1, $page - 1) . $searchQuery ?>" class="px-3 py-1 border rounded text-sm bg-gray-50 hover:bg-gray-100">Anterior</a>
                    <a href="?route=admin/authors&page=<?= min(max(1, $totalPages), $page + 1) . $searchQuery ?>" class="px-3 py-1 border rounded text-sm bg-gray-50 hover:bg-gray-100">Próxima</a>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
<?php elseif ($action === 'create'): ?>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Cadastrar Autor</h2>
        
        <form action="?route=admin/authors/create&action=create" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nome do Autor</label>
                <input type="text" name="name" id="name" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>
            <div>
                <label for="biography" class="block text-sm font-medium text-gray-700">Biografia</label>
                <textarea name="biography" id="biography" rows="4" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"></textarea>
            </div>
            <div>
                <label for="photo" class="block text-sm font-medium text-gray-700">Foto do Autor (Opcional)</label>
                <input type="file" name="photo" id="photo" accept="image/*" class="mt-1 block w-fit text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>
            <div class="flex justify-end space-x-3 pt-4">
                <a href="?route=admin/authors" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancelar</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">Salvar</button>
            </div>
        </form>
    </div>

<?php elseif ($action == 'edit' && isset($author)): ?>
    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Editar Autor</h2>
        
        <form action="?route=admin/authors/edit&action=edit&id=<?= $author['id'] ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nome do Autor</label>
                <input type="text" name="name" id="name" value="<?= htmlspecialchars($author['name']) ?>" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm">
            </div>

            <div>
                <label for="biography" class="block text-sm font-medium text-gray-700">Biografia</label>
                <textarea name="biography" id="biography" rows="4" required class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm"><?= htmlspecialchars($author['biography']) ?></textarea>
            </div>

            <div>
                <label for="photo" class="block text-sm font-medium text-gray-700">Foto do Autor (Opcional)</label>
                <?php if (!empty($author['photo_url'])): ?>
                    <div class="my-2 flex items-center space-x-3">
                        <img src="<?= htmlspecialchars($author['photo_url']) ?>" alt="Foto atual" class="w-16 h-16 object-cover rounded-full border">
                        <span class="text-xs text-gray-500">Foto atual cadastrada. Envie um novo arquivo apenas se quiser alterá-la.</span>
                    </div>
                <?php endif; ?>
                <input type="file" name="photo" id="photo" accept="image/*" class="mt-1 block w-fit text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            </div>

            <div class="flex justify-end space-x-3 pt-4">
                <a href="?route=admin/authors" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">Cancelar</a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">Salvar Alterações</button>
            </div>
        </form>
    </div>
    
<?php endif; ?>


<div id="authorModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-lg w-full p-6 shadow-xl relative space-y-4">
        <div class="flex justify-between items-center border-b pb-3">
            <h3 id="modalName" class="text-lg font-bold text-gray-800"></h3>
            <button onclick="closeAuthorModal()" class="text-gray-400 hover:text-gray-600 font-bold text-xl">&times;</button>
        </div>
        
        <div class="flex flex-col items-center space-y-3">
            <img id="modalPhoto" src="" alt="Foto do Autor" class="w-32 h-32 object-cover rounded-full hidden border">
            <p id="modalPhotoPlaceholder" class="text-xs text-gray-400 italic hidden">Sem foto cadastrada</p>
        </div>

        <div>
            <h4 class="text-xs font-semibold text-gray-500 uppercase mb-1">Biografia</h4>
            <p id="modalBio" class="text-sm text-gray-700 whitespace-pre-line"></p>
        </div>

        <div class="flex justify-end pt-2">
            <button onclick="closeAuthorModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm font-medium hover:bg-gray-300">Fechar</button>
        </div>
    </div>
</div>

<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-xl space-y-4">
        <h3 class="text-lg font-bold text-gray-800">Confirmar Exclusão</h3>
        
        <p class="text-sm text-gray-600">
            Tem certeza de que deseja excluir o autor <strong id="deleteAuthorName"></strong>? Esta ação não poderá ser desfeita.
        </p>

        <form action="?route=admin/authors/delete" method="POST" class="flex justify-end space-x-3 pt-2">
            <input type="hidden" name="id" id="deleteAuthorId" value="">
            <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md text-sm font-medium hover:bg-gray-300 transition-colors">
                Cancelar
            </button>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md text-sm font-medium hover:bg-red-700 transition-colors">
                Excluir
            </button>
        </form>
    </div>
</div>

<script>
    function openAuthorModal(name, bio, photoUrl) {
        document.getElementById('modalName').textContent = name;
        document.getElementById('modalBio').textContent = bio;

        const photoImg = document.getElementById('modalPhoto');
        const photoPlaceholder = document.getElementById('modalPhotoPlaceholder');

        if (photoUrl && photoUrl.trim() !== '') {
            photoImg.src = photoUrl;
            photoImg.classList.remove('hidden');
            photoPlaceholder.classList.add('hidden');
        } else {
            photoImg.classList.add('hidden');
            photoPlaceholder.classList.remove('hidden');
        }

        document.getElementById('authorModal').classList.remove('hidden');
    }

    function closeAuthorModal() {
        document.getElementById('authorModal').classList.add('hidden');
    }

    function openDeleteModal(id, name) {
        document.getElementById('deleteAuthorId').value = id;
        document.getElementById('deleteAuthorName').textContent = name;
        document.getElementById('deleteModal').classList.remove('hidden');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.add('hidden');
    }
</script>