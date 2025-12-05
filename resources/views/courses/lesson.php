<?php use App\Helpers\Session; use App\Helpers\Csrf; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?> - TechTonicML</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a',
                        secondary: '#334155',
                        accent: '#3b82f6',
                    }
                }
            }
        }
    </script>
    <style>
        .prose h1, .prose h2, .prose h3 { margin-top: 1.5rem; margin-bottom: 0.75rem; font-weight: 600; }
        .prose p { margin-bottom: 1rem; line-height: 1.7; }
        .prose ul, .prose ol { margin-left: 1.5rem; margin-bottom: 1rem; }
        .prose code { background: #f1f5f9; padding: 0.2rem 0.4rem; border-radius: 0.25rem; }
        .prose pre { background: #1e293b; color: #e2e8f0; padding: 1rem; border-radius: 0.5rem; overflow-x: auto; }
        .sidebar-open { transform: translateX(0); }
        .sidebar-closed { transform: translateX(-100%); }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Mobile Header -->
    <div class="lg:hidden bg-primary text-white p-4 flex items-center justify-between sticky top-0 z-50">
        <button onclick="toggleSidebar()" class="p-2">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
            </svg>
        </button>
        <a href="/course/<?= htmlspecialchars($course['slug']) ?>" class="text-sm font-medium truncate max-w-[200px]">
            <?= htmlspecialchars($course['title']) ?>
        </a>
        <a href="/dashboard" class="text-xs">Exit</a>
    </div>

    <div class="flex">
        <!-- Sidebar Overlay (Mobile) -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-50 w-72 lg:w-80 bg-primary text-white flex-shrink-0 overflow-y-auto h-screen sidebar-closed lg:sidebar-open transition-transform duration-300 ease-in-out lg:transform-none">
            <div class="p-4 border-b border-gray-700 flex items-center">
                <img src="/assets/images/logo.png" alt="TechTonicML" class="h-8 w-auto mr-3">
                <a href="/course/<?= htmlspecialchars($course['slug']) ?>" class="text-lg font-bold hover:text-accent truncate">
                    <?= htmlspecialchars($course['title']) ?>
                </a>
            </div>
            <?php if ($allLessonsCompleted): ?>
                <div class="p-4 border-t border-gray-700">
                    <button id="finishCourseBtn" 
                            class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-3 rounded-lg font-semibold transition-colors"
                            data-course-id="<?= $course['id'] ?>">
                        Finish Course & Get Certificate
                    </button>
                </div>
            <?php endif; ?>
            <nav class="p-4">
                <?php foreach ($modules as $module): ?>
                    <div class="mb-4">
                        <h3 class="text-sm uppercase text-gray-400 font-semibold mb-2"><?= htmlspecialchars($module['title']) ?></h3>
                        <ul class="space-y-1">
                            <?php foreach ($module['lessons'] as $l): ?>
                                <?php $isActive = $l['id'] == $lesson['id']; ?>
                                <?php $isDone = in_array($l['id'], $completedLessons); ?>
                                <li>
                                    <a href="/lesson/<?= $l['id'] ?>" onclick="closeSidebar()"
                                       class="flex items-center px-3 py-2 rounded-md text-sm <?= $isActive ? 'bg-accent text-white' : 'hover:bg-secondary' ?>">
                                        <?php if ($isDone): ?>
                                            <span class="text-green-400 mr-2">✓</span>
                                        <?php elseif ($l['type'] === 'quiz'): ?>
                                            <span class="text-yellow-400 mr-2">?</span>
                                        <?php elseif ($l['type'] === 'video'): ?>
                                            <span class="text-gray-500 mr-2">▶</span>
                                        <?php elseif ($l['type'] === 'pdf'): ?>
                                            <span class="text-red-400 mr-2">📄</span>
                                        <?php else: ?>
                                            <span class="text-gray-500 mr-2">○</span>
                                        <?php endif; ?>
                                        <span class="truncate"><?= htmlspecialchars($l['title']) ?></span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </nav>
            <div class="p-4 border-t border-gray-700">
                <a href="/dashboard" class="text-sm text-gray-400 hover:text-white flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-grow p-4 sm:p-6 lg:p-8 min-h-screen lg:ml-0">
            <div class="max-w-4xl mx-auto">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold text-gray-800 mb-4 lg:mb-6"><?= htmlspecialchars($lesson['title']) ?></h1>

                <!-- Content Area -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-4 lg:mb-6">
                    <?php if ($lesson['type'] === 'video'): ?>
                        <!-- Video Player -->
                        <div class="aspect-video bg-black">
                            <?php 
                            $videoUrl = $lesson['content_url'];
                            if (strpos($videoUrl, 'youtube.com/watch') !== false) {
                                preg_match('/v=([^&]+)/', $videoUrl, $matches);
                                $videoUrl = 'https://www.youtube.com/embed/' . ($matches[1] ?? '');
                            } elseif (strpos($videoUrl, 'youtu.be/') !== false) {
                                $videoUrl = str_replace('youtu.be/', 'www.youtube.com/embed/', $videoUrl);
                            }
                            ?>
                            <iframe src="<?= htmlspecialchars($videoUrl) ?>" 
                                    class="w-full h-full" 
                                    frameborder="0" 
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                    allowfullscreen></iframe>
                        </div>
                        
                    <?php elseif ($lesson['type'] === 'pdf'): ?>
                        <!-- PDF Viewer -->
                        <div class="p-4 bg-gray-50 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                            <span class="text-gray-700 font-medium flex items-center">📄 PDF Document</span>
                            <a href="<?= htmlspecialchars($lesson['content_url']) ?>" target="_blank" 
                               class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                                Download PDF
                            </a>
                        </div>
                        <div class="h-[400px] sm:h-[500px] lg:h-[600px]">
                            <iframe src="<?= htmlspecialchars($lesson['content_url']) ?>" 
                                    class="w-full h-full border-0"></iframe>
                        </div>
                        
                    <?php elseif ($lesson['type'] === 'text'): ?>
                        <!-- Text/Article Content -->
                        <div class="p-4 sm:p-6 lg:p-8 prose max-w-none">
                            <?= $lesson['body_text'] ?>
                        </div>
                        
                    <?php elseif ($lesson['type'] === 'quiz'): ?>
                        <!-- Quiz Type - Redirect to Quiz -->
                        <div class="p-8 sm:p-12 text-center">
                            <div class="text-5xl sm:text-6xl mb-4">🧠</div>
                            <h2 class="text-xl sm:text-2xl font-bold text-gray-800 mb-4">Ready for a Quiz?</h2>
                            <p class="text-gray-600 mb-6">Test your knowledge from this module.</p>
                            <a href="/lesson/<?= $lesson['id'] ?>/quiz" 
                               class="inline-block bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white px-6 sm:px-8 py-3 rounded-lg font-semibold transition-all hover:shadow-lg">
                                Start Quiz
                            </a>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
                    <div>
                        <?php if ($lesson['type'] === 'video'): ?>
                            <span class="text-gray-500 text-sm">▶ Video Lesson</span>
                        <?php elseif ($lesson['type'] === 'pdf'): ?>
                            <span class="text-gray-500 text-sm">📄 PDF Document</span>
                        <?php elseif ($lesson['type'] === 'text'): ?>
                            <span class="text-gray-500 text-sm">📝 Reading Material</span>
                        <?php elseif ($lesson['type'] === 'quiz'): ?>
                            <span class="text-gray-500 text-sm">🧠 Interactive Quiz</span>
                        <?php endif; ?>
                    </div>
                    
                    <?php if ($lesson['type'] !== 'quiz'): ?>
                        <div class="w-full sm:w-auto">
                            <?php if ($isCompleted): ?>
                                <span class="block sm:inline-block text-center bg-green-100 text-green-700 px-6 py-3 rounded-lg font-semibold">
                                    ✓ Completed
                                </span>
                            <?php else: ?>
                                <button id="markCompleteBtn" 
                                        class="w-full sm:w-auto bg-accent hover:bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold transition-colors"
                                        data-lesson-id="<?= $lesson['id'] ?>"
                                        data-course-id="<?= $course['id'] ?>">
                                    Mark as Complete
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            sidebar.classList.toggle('sidebar-open');
            sidebar.classList.toggle('sidebar-closed');
            overlay.classList.toggle('hidden');
        }
        
        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (window.innerWidth < 1024) {
                sidebar.classList.remove('sidebar-open');
                sidebar.classList.add('sidebar-closed');
                overlay.classList.add('hidden');
            }
        }

        document.getElementById('markCompleteBtn')?.addEventListener('click', async function() {
            const lessonId = this.dataset.lessonId;
            const courseId = this.dataset.courseId;
            this.disabled = true;
            this.textContent = 'Saving...';
            
            try {
                const response = await fetch('/api/progress', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        lesson_id: lessonId,
                        course_id: courseId,
                        csrf_token: '<?= Csrf::generate() ?>'
                    })
                });

                if (response.ok) {
                    this.textContent = '✓ Completed';
                    this.classList.remove('bg-accent', 'hover:bg-blue-600');
                    this.classList.add('bg-green-100', 'text-green-700');
                    setTimeout(() => location.reload(), 500);
                } else {
                    this.textContent = 'Error - Try Again';
                    this.disabled = false;
                }
            } catch (e) {
                this.textContent = 'Error - Try Again';
                this.disabled = false;
            }
        });

        document.getElementById('finishCourseBtn')?.addEventListener('click', async function() {
            const courseId = this.dataset.courseId;
            this.disabled = true;
            this.textContent = 'Processing...';

            try {
                const response = await fetch('/api/finish-course', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        course_id: courseId,
                        csrf_token: '<?= Csrf::generate() ?>'
                    })
                });

                if (response.ok) {
                    this.textContent = 'Request Sent!';
                    this.classList.remove('bg-green-600', 'hover:bg-green-700');
                    this.classList.add('bg-green-500');
                    alert('Certificate request sent successfully! The admin will review it.');
                    setTimeout(() => location.reload(), 1000);
                } else {
                    const errorData = await response.json();
                    this.textContent = `Error: ${errorData.message || 'Try Again'}`;
                    this.disabled = false;
                }
            } catch (e) {
                this.textContent = 'Error - Try Again';
                this.disabled = false;
            }
        });
    </script>
</body>
</html>
