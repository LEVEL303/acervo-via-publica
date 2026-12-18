<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Autores</h2>

    <form action="index.php" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
        <input type="hidden" name="route" value="authors">
        <input type="text" name="search" value="<?= htmlspecialchars($search ?? '') ?>" placeholder="Buscar por nome..." class="px-3 py-1.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 w-full sm:w-64">
        <button type="submit" class="bg-indigo-900 hover:bg-indigo-800 text-white px-3 py-1.5 rounded-md text-sm font-medium transition-colors">
            Buscar
        </button>
        <?php if (!empty($search)): ?>
            <a href="?route=authors" class="text-xs text-gray-500 hover:text-gray-700 underline">Limpar</a>
        <?php endif; ?>
    </form>
</div>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
    <?php if (empty($authors)): ?>
        <p class="col-span-full text-center text-gray-500 py-8">Nenhum autor encontrado.</p>
    <?php else: ?>
        <?php foreach ($authors as $author): ?>
            <a href="?route=author&id=<?= (int) $author['id'] ?>" class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-4 flex flex-col items-center text-center group">
                <div class="w-24 h-24 mb-3 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center border">
                    <?php if (!empty($author['photo_url'])): ?>
                        <img src="<?= htmlspecialchars($author['photo_url']) ?>" alt="<?= htmlspecialchars($author['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                    <?php else: ?>
                        <span class="text-gray-400 text-xs italic">Sem foto</span>
                    <?php endif; ?>
                </div>
                <h3 class="font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors text-sm">
                    <?= htmlspecialchars($author['name']) ?>
                </h3>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php if (isset($page) && isset($totalPages) && $totalPages > 1): ?>
    <div class="flex justify-between items-center mt-8 pt-4 border-t border-gray-200">
        <span class="text-sm text-gray-600">Página <?= $page . ' de ' . max(1, $totalPages) ?></span>
        <div class="space-x-2">
            <?php $searchQuery = !empty($search) ? '&search=' . urlencode($search) : ''; ?>
            <a href="?route=authors&page=<?= max(1, $page - 1) . $searchQuery ?>" class="px-3 py-1 border rounded text-sm bg-white hover:bg-gray-100">Anterior</a>
            <a href="?route=authors&page=<?= min(max(1, $totalPages), $page + 1) . $searchQuery ?>" class="px-3 py-1 border rounded text-sm bg-white hover:bg-gray-100">Próxima</a>
        </div>
    </div>
<?php endif; ?>
