<?php use App\Helpers\Session; ?>
<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="mb-6 sm:mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
    <div>
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-800">Manage Users</h1>
        <p class="text-gray-600 mt-1 text-sm sm:text-base">View and manage platform users.</p>
    </div>
    <a href="/admin" class="text-accent hover:underline text-sm">← Dashboard</a>
</div>

<!-- Mobile View: Cards -->
<div class="sm:hidden space-y-4">
    <?php foreach ($users as $user): ?>
        <div class="bg-white rounded-xl shadow p-4">
            <div class="flex items-center justify-between mb-2">
                <h3 class="font-semibold text-gray-800"><?= htmlspecialchars($user['name']) ?></h3>
                <span class="px-2 py-1 text-xs font-semibold rounded-full 
                    <?= $user['role'] === 'admin' ? 'bg-red-100 text-red-800' : ($user['role'] === 'instructor' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800') ?>">
                    <?= ucfirst($user['role']) ?>
                </span>
            </div>
            <p class="text-sm text-gray-500"><?= htmlspecialchars($user['email']) ?></p>
            <p class="text-xs text-gray-400 mt-1">Joined: <?= date('M d, Y', strtotime($user['created_at'])) ?></p>
        </div>
    <?php endforeach; ?>
</div>

<!-- Desktop View: Table -->
<div class="hidden sm:block bg-white shadow-lg rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Joined</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($users as $user): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-purple-500 flex items-center justify-center text-white font-bold mr-3">
                                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                </div>
                                <div class="font-medium text-gray-900"><?= htmlspecialchars($user['name']) ?></div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            <?= htmlspecialchars($user['email']) ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full 
                                <?= $user['role'] === 'admin' ? 'bg-red-100 text-red-800' : ($user['role'] === 'instructor' ? 'bg-purple-100 text-purple-800' : 'bg-green-100 text-green-800') ?>">
                                <?= ucfirst($user['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-gray-500">
                            <?= date('M d, Y', strtotime($user['created_at'])) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
