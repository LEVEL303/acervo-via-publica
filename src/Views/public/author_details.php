<div class="mb-6">
    <a href="?route=authors" class="text-sm text-indigo-700 hover:underline">&larr; Voltar para Autores</a>
</div>

<section class="mb-10 flex flex-col md:flex-row gap-8 items-start">
    <div class="w-full md:w-72 lg:w-80 shrink-0">
        <?php if (!empty($author['photo_url'])): ?>
            <img src="<?= htmlspecialchars($author['photo_url']) ?>" alt="<?= htmlspecialchars($author['name']) ?>" class="w-full h-80 md:h-96 object-cover rounded-lg shadow-sm">
        <?php else: ?>
            <div class="w-full h-80 md:h-96 rounded-lg bg-gray-100 flex items-center justify-center text-sm text-gray-400 italic">
                Sem foto
            </div>
        <?php endif; ?>
    </div>

    <?php if (isset($author) && isset($totalBooks)): ?>
        <div class="flex-1 space-y-3">
            <h1 class="text-3xl font-bold text-gray-900"><?= htmlspecialchars($author['name']) ?></h1>
            <p class="text-sm text-gray-600">Livros cadastrados: <strong><?= $totalBooks ?></strong></p>
            <p class="text-gray-700 whitespace-pre-line leading-relaxed pt-2"><?= htmlspecialchars($author['biography']) ?></p>
        </div>
    <?php endif; ?>
</section>

<section>
    <h2 class="text-xl font-bold text-gray-800 mb-4">Livros do Autor</h2>

    <?php if (empty($books)): ?>
        <p class="text-gray-500">Nenhum livro cadastrado para este autor.</p>
    <?php else: ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <?php foreach ($books as $book): ?>
                <a href="#" class="bg-white rounded-lg shadow hover:shadow-md transition-shadow p-3 flex flex-col group">
                    <div class="aspect-[3/4] w-full bg-gray-100 rounded overflow-hidden mb-3">
                        <?php if (!empty($book['cover_image_url'])): ?>
                            <img src="<?= htmlspecialchars($book['cover_image_url']) ?>" alt="<?= htmlspecialchars($book['title']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-xs text-gray-400 italic">Sem capa</div>
                        <?php endif; ?>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors"><?= htmlspecialchars($book['title']) ?></h3>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
