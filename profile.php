<!DOCTYPE html>
<html lang="en">

<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: ./login.php");
}

$title = "Profile";
require "./components/head.php";
require_once "./controllers/oop/Database.php";
require_once "./controllers/oop/Post.php";

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

// Get user's posts
$postObj = new oop\Post();
$userPosts = $postObj->getPostsByUserId($user['id']);
?>

<body>
    <div class="min-h-screen">
        <?php
        $attribute = [
            'title' => "Profile",
        ];

        require("./components/header.php");
        ?>

        <main class="max-w-5xl mx-auto px-4 py-12">
            <!-- Profile Card -->
            <div class="card p-8 mb-8">
                <div class="flex items-start gap-6">
                    <div class="w-24 h-24 bg-gradient-to-br from-gray-700 to-gray-900 rounded-full flex items-center justify-center text-white text-3xl font-bold">
                        <?php echo strtoupper(substr($user['first_name'], 0, 1) . substr($user['last_name'], 0, 1)); ?>
                    </div>
                    <div class="flex-1">
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            <?php echo htmlspecialchars($user['first_name'] . " " . $user['last_name']); ?>
                        </h1>
                        <p class="text-gray-600 mb-4"><?php echo htmlspecialchars($user['email']); ?></p>
                        <div class="flex gap-6 text-sm">
                            <div>
                                <span class="text-gray-500">User ID:</span>
                                <span class="font-medium text-gray-900">#<?php echo $user['id']; ?></span>
                            </div>
                            <div>
                                <span class="text-gray-500">Total Posts:</span>
                                <span class="font-medium text-gray-900"><?php echo count($userPosts); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User's Posts Section -->
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-4">Your Posts</h2>
            </div>

            <?php if (empty($userPosts)): ?>
                <div class="card p-12 text-center">
                    <p class="text-gray-500 text-lg mb-4">You haven't created any posts yet.</p>
                    <a href="./create-post.php" class="btn-primary inline-block">
                        Create Your First Post
                    </a>
                </div>
            <?php else: ?>
                <div class="grid gap-6">
                    <?php foreach ($userPosts as $post): ?>
                        <div class="card p-6">
                            <div class="flex items-start justify-between mb-4">
                                <a href="./view-post.php?id=<?php echo $post['id']; ?>" class="flex-1">
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2 hover:text-gray-700">
                                        <?php echo htmlspecialchars($post['title']); ?>
                                    </h3>
                                    <p class="text-gray-600 line-clamp-2">
                                        <?php
                                        $content = htmlspecialchars($post['content']);
                                        echo strlen($content) > 150 ? substr($content, 0, 150) . '...' : $content;
                                        ?>
                                    </p>
                                </a>
                                <div class="flex gap-2 ml-4">
                                    <a href="./edit-post.php?id=<?php echo $post['id']; ?>" class="btn-secondary text-sm py-2 px-4">
                                        Edit
                                    </a>
                                    <form action="./controllers/delete-post.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');" class="inline">
                                        <input type="hidden" name="postId" value="<?php echo $post['id']; ?>">
                                        <button type="submit" class="btn-danger text-sm py-2 px-4">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </div>
                            <div class="text-sm text-gray-500 pt-4 border-t border-gray-100">
                                <span>Posted on <?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                                <?php if ($post['updated_at'] != $post['created_at']): ?>
                                    <span class="ml-3">• Updated on <?php echo date('M d, Y', strtotime($post['updated_at'])); ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>
    </div>
</body>

</html>