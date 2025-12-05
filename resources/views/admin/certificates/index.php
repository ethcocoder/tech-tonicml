<?php require __DIR__ . '/../../layouts/header.php'; ?>
<?php use App\Helpers\Csrf; ?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Manage Certificates</h1>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        User Name
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Course Title
                    </th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                    </th>
                    <th scope="col" class="relative px-6 py-3">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php if (!empty($certificates)): ?>
                    <?php foreach ($certificates as $certificate): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <?= htmlspecialchars($certificate['id']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= htmlspecialchars($certificate['user_name']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= htmlspecialchars($certificate['course_title']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <?= htmlspecialchars($certificate['status']) ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <?php if ($certificate['status'] === 'pending'): ?>
                                    <form action="/admin/certificates/<?= htmlspecialchars($certificate['id']) ?>/approve" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to approve this certificate request?');">
                                        <?= Csrf::field() ?>
                                        <button type="submit" class="text-green-600 hover:text-green-900 mr-4">Approve</button>
                                    </form>
                                    <form action="/admin/certificates/<?= htmlspecialchars($certificate['id']) ?>/reject" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to reject this certificate request?');">
                                        <?= Csrf::field() ?>
                                        <button type="submit" class="text-red-600 hover:text-red-900">Reject</button>
                                    </form>
                                <?php else: ?>
                                    <span class="text-gray-500"><?= htmlspecialchars(ucfirst($certificate['status'])) ?></span>
                                <?php endif; ?>
                                <a href="/admin/certificates/<?= htmlspecialchars($certificate['id']) ?>" class="text-indigo-600 hover:text-indigo-900 ml-4">View</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">
                            No certificates found.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>