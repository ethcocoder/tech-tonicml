<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">User Profile</h1>

    <?php if (App\Helpers\Session::has('success')): ?>
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4" role="alert">
            <p><?= App\Helpers\Session::flash('success') ?></p>
        </div>
    <?php endif; ?>

    <?php if (App\Helpers\Session::has('error')): ?>
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4" role="alert">
            <p><?= App\Helpers\Session::flash('error') ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Name:</label>
            <p class="text-gray-800 text-lg"><?= htmlspecialchars($user['name']) ?></p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Email:</label>
            <p class="text-gray-800 text-lg"><?= htmlspecialchars($user['email']) ?></p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Role:</label>
            <p class="text-gray-800 text-lg"><?= htmlspecialchars(ucfirst($user['role'])) ?></p>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Member Since:</label>
            <p class="text-gray-800 text-lg"><?= date('F j, Y', strtotime($user['created_at'])) ?></p>
        </div>

        <div class="mt-6">
            <a href="/profile-settings" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Edit Profile Settings
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>