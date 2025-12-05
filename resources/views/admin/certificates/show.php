<?php require __DIR__ . '/../../layouts/header.php'; ?>

<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Certificate Details</h1>

    <div class="bg-white shadow-md rounded-lg p-6">
        <div class="mb-4">
            <p class="text-gray-600"><strong>Certificate ID:</strong> <?= htmlspecialchars($certificate['id']) ?></p>
        </div>
        <div class="mb-4">
            <p class="text-gray-600"><strong>User Name:</strong> <?= htmlspecialchars($certificate['user_name']) ?></p>
        </div>
        <div class="mb-4">
            <p class="text-gray-600"><strong>Course Title:</strong> <?= htmlspecialchars($certificate['course_title']) ?></p>
        </div>
        <div class="mb-4">
            <p class="text-gray-600"><strong>Issue Date:</strong> <?= htmlspecialchars($certificate['issue_date']) ?></p>
        </div>
        <div class="mb-4">
            <p class="text-gray-600"><strong>Unique Code:</strong> <?= htmlspecialchars($certificate['unique_code']) ?></p>
        </div>
        <div class="mt-6">
            <a href="/admin/certificates" class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded inline-flex items-center">
                <svg class="w-4 h-4 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M12.707 14.707a1 1 0 01-1.414 0L7.414 10.414a1 1 0 010-1.414l3.879-3.879a1 1 0 011.414 1.414L9.828 9l2.879 2.879a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Back to Certificates
            </a>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>