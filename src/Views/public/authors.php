<h2 class="text-2xl font-bold text-gray-800 mb-6">Autores</h2>

<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
    <?php foreach ($authors as $author): ?>
        <a href="#" class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-4 flex flex-col items-center text-center group">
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
</div>

<div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-200">
    <span class="text-sm text-gray-600">Página <?= $page . ' de ' . $totalPages ?></span>
    <div class="space-x-2">
        <a href="?route=authors&page=<?= (($page - 1) >= 1) ? ($page - 1) : $page ?>" class="px-3 py-1 border rounded text-sm bg-gray-50 hover:bg-gray-100">Anterior</a>
        <a href="?route=authors&page=<?= (($page + 1) <= $totalPages) ? ($page + 1) : $page ?>" class="px-3 py-1 border rounded text-sm bg-gray-50 hover:bg-gray-100">Próxima</a>
    </div>
</div>
