<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
    <?php if (!$post): ?>
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <h3 class="text-xl font-semibold text-gray-700 mb-2">Post not found</h3>
            <a href="./home.php" class="text-indigo-600 hover:text-indigo-800">Return to Home</a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <!-- Post Header -->
            <div class="bg-gray-800 px-6 py-4 flex justify-between items-center">
                <h1 class="text-2xl font-bold text-white">
                    <?php echo htmlspecialchars($post['title']); ?>
                </h1>
                <a href="./home.php" class="text-gray-300 hover:text-white transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
            </div>

            <!-- Post Image -->
            <?php if (isset($post['image']) && !empty($post['image'])): ?>
                <div class="w-full">
                    <img
                        src="<?php echo htmlspecialchars($post['image']); ?>"
                        alt="<?php echo htmlspecialchars($post['title']); ?>"
                        class="w-full max-h-[500px] object-cover">
                </div>
            <?php endif; ?>

            <!-- Post Meta -->
            <div class="px-6 py-3 border-b border-gray-200 bg-gray-50">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div class="flex items-center gap-4 text-sm text-gray-600">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="font-medium"><?php echo htmlspecialchars($post['full_name'] ?? 'Anonymous'); ?></span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-1 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span title="Created at"><?php echo htmlspecialchars($post['created_at']); ?></span>
                        </div>
                        <?php if (isset($post['updated_at']) && $post['updated_at'] != $post['created_at']): ?>
                            <div class="flex items-center text-orange-600">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                <span title="Updated at">Updated: <?php echo htmlspecialchars($post['updated_at']); ?></span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <!-- Actions for Owner -->
                    <?php if (isset($_SESSION['user']['id']) && $post['user_id'] == $_SESSION['user']['id']): ?>
                        <div class="flex space-x-2">
                            <a href="./edit_post.php?id=<?php echo $post['id']; ?>" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                                Edit
                            </a>
                            <button onclick="confirmDelete(<?php echo $post['id']; ?>)" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Delete
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Post Body -->
            <div class="px-6 py-8">
                <div class="prose max-w-none text-gray-800">
                    <?php echo htmlspecialchars($post['body']); ?>
                </div>
            </div>

        </div>
    <?php endif; ?>
</div>