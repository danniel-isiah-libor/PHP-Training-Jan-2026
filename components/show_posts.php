<?php
require_once "./oop/Database.php";
require_once "./oop/Post.php";

use oop\Post;

$postClass = new Post();
$posts = $postClass->list();
?>

<div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl text-gray-800">All Posts</h1>
    </div>

    <?php if (isset($_SESSION['success'])): ?>
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?php echo $_SESSION['success']; ?></span>
            <?php unset($_SESSION['success']); ?>
        </div>
    <?php endif; ?>

    <?php if (isset($_SESSION['errors'])): ?>
        <?php foreach ($_SESSION['errors'] as $error): ?>
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline"><?php echo $error; ?></span>
            </div>
        <?php endforeach; ?>
        <?php unset($_SESSION['errors']); ?>
    <?php endif; ?>

    <?php if (empty($posts)): ?>
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <h3 class="text-xl font-semibold text-gray-700 mb-2">No posts yet</h3>
            <p class="text-gray-500 mb-4">Be the first to create a post!</p>
            <a href="./create_post.php" class="inline-block px-6 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                Create Your First Post
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 min-[576px]:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 min-[1400px]:grid-cols-6 gap-6">
            <?php foreach ($posts as $post): ?>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition flex flex-col">
                    <!-- Post Header -->
                    <div class="bg-gray-800 px-6 py-4">
                        <h2 class="text-2xl font-bold text-white">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h2>
                    </div>

                    <!-- Post Meta -->
                    <div class="px-6 py-3 border-b border-gray-200 bg-gray-50">
                        <div class="flex items-center justify-between text-sm text-gray-600">
                            <div class="flex items-center flex-wrap gap-4">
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
                        </div>
                    </div>

                    <!-- Post Image -->
                    <?php if (isset($post['image']) && !empty($post['image'])): ?>
                        <div class="w-full">
                            <img
                                src="<?php echo htmlspecialchars($post['image']); ?>"
                                alt="<?php echo htmlspecialchars($post['title']); ?>"
                                class="w-full h-64 object-cover">
                        </div>
                    <?php endif; ?>

                    <!-- Post Body Preview -->
                    <div class="px-6 py-4">
                        <p class="text-gray-700 line-clamp-3">
                            <?php echo nl2br(htmlspecialchars(substr($post['body'], 0, 200))); ?>
                            <?php if (strlen($post['body']) > 200): ?>
                                <span class="text-gray-400">...</span>
                            <?php endif; ?>
                        </p>
                    </div>

                    <!-- Post Actions -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
                        <div class="flex items-center justify-between">
                            <a href="./view_post.php?id=<?php echo $post['id']; ?>" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900 transition flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                                Read More
                            </a>

                            <?php if (isset($post['user_id']) && isset($_SESSION['user']['id']) && $post['user_id'] == $_SESSION['user']['id']): ?>
                                <div class="flex space-x-2">
                                    <a href="./edit_post.php?id=<?php echo $post['id']; ?>" class="px-4 py-2 bg-yellow-500 text-white rounded-lg hover:bg-yellow-600 transition flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <button onclick="confirmDelete(<?php echo $post['id']; ?>)" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
    function confirmDelete(postId) {
        if (confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
            window.location.href = './controllers/delete_post.php?id=' + postId;
        }
    }
</script>