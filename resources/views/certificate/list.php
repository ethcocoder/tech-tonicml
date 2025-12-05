<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">My Certificates</h1>

    <?php if (empty($certificates)): ?>
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
            <p class="font-bold">No Certificates Yet!</p>
            <p>It looks like you haven't earned any certificates yet. Complete courses to start earning them.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($certificates as $certificate): ?>
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300">
                    <div class="p-6">
                        <h2 class="text-xl font-semibold text-gray-800 mb-2"><?= htmlspecialchars($certificate['course_title']) ?></h2>
                        <p class="text-gray-600 text-sm mb-4">Issued on: <?= date('F j, Y', strtotime($certificate['issue_date'])) ?></p>
                        <p class="text-gray-700 mb-4">Unique Code: <span class="font-mono text-sm bg-gray-100 px-2 py-1 rounded"><?= htmlspecialchars($certificate['unique_code']) ?></span></p>
                        <a href="/certificate/<?= htmlspecialchars($certificate['unique_code']) ?>" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition-colors duration-300">
                            View Certificate
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>