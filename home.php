<!DOCTYPE html>
<html lang="en">

<?php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: ./login.php");
}
$title = "Home";

require "./components/head.php";

// Fetch all posts from database on page load
require_once "./controllers/oop/Database.php";
require_once "./controllers/oop/Post.php";

$postObj = new oop\Post();
$posts = $postObj->getAllPosts();

$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['success']);

?>

<body>
  <div class="min-h-screen">
    <?php
    $attribute = [
      'title' => 'Home',
    ];

    require("./components/header.php");
    ?>

    <main class="max-w-6xl mx-auto px-4 py-12">
      <div class="flex items-center justify-between mb-8">
        <div>
          <h1 class="text-4xl font-bold text-gray-900">Community Posts</h1>
          <p class="text-gray-500 mt-2">Explore what others are sharing</p>
        </div>
        <a href="./create-post.php" class="btn-primary">
          Create Post
        </a>
      </div>

      <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <?php if (empty($posts)): ?>
        <div class="card p-12 text-center">
          <p class="text-gray-500 text-lg mb-4">No posts yet. Be the first to share something!</p>
          <a href="./create-post.php" class="btn-primary inline-block">
            Create First Post
          </a>
        </div>
      <?php else: ?>
        <div class="grid gap-6">
          <?php foreach ($posts as $post): ?>
            <a href="./view-post.php?id=<?php echo $post['id']; ?>" class="card p-6 block hover:shadow-lg transition-all duration-200">
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <h2 class="text-2xl font-semibold text-gray-900 mb-2">
                    <?php echo htmlspecialchars($post['title']); ?>
                  </h2>
                  <p class="text-gray-600 mb-4 line-clamp-2">
                    <?php
                    $content = htmlspecialchars($post['content']);
                    echo strlen($content) > 200 ? substr($content, 0, 200) . '...' : $content;
                    ?>
                  </p>
                  <div class="flex items-center gap-3 text-sm text-gray-500">
                    <span class="font-medium text-gray-700">
                      <?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
                    </span>
                    <span>•</span>
                    <span><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
                  </div>
                </div>
                <?php if ($post['user_id'] == $user['id']): ?>
                  <span class="text-xs bg-gray-100 text-gray-600 px-3 py-1 rounded-full">Your post</span>
                <?php endif; ?>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>
</body>

</html>