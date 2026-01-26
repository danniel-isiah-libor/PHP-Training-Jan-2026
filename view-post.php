<!DOCTYPE html>
<html lang="en">

<?php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: ./login.php");
  exit();
}

require_once "./controllers/oop/Database.php";
require_once "./controllers/oop/Post.php";

$title = "View Post";
require "./components/head.php";

$user = $_SESSION['user'];
$postId = $_GET['id'] ?? null;

if (!$postId) {
  header("Location: ./home.php");
  exit();
}

$postObj = new oop\Post();
$post = $postObj->getPostById($postId);

if (!$post) {
  header("Location: ./home.php");
  exit();
}

$isOwner = $post['user_id'] == $user['id'];
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['success']);
?>

<body>
  <div class="min-h-screen">
    <?php
    $attribute = ['title' => 'View Post'];
    require("./components/header.php");
    ?>

    <main class="max-w-4xl mx-auto px-4 py-12">
      <?php if ($success): ?>
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
          <?php echo htmlspecialchars($success); ?>
        </div>
      <?php endif; ?>

      <div class="card p-8">
        <div class="flex items-start justify-between mb-6">
          <div class="flex-1">
            <h1 class="text-4xl font-bold text-gray-900 mb-3">
              <?php echo htmlspecialchars($post['title']); ?>
            </h1>
            <div class="flex items-center gap-3 text-sm text-gray-500">
              <span class="font-medium text-gray-700">
                <?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?>
              </span>
              <span>•</span>
              <span><?php echo date('M d, Y', strtotime($post['created_at'])); ?></span>
              <?php if ($post['updated_at'] != $post['created_at']): ?>
                <span>•</span>
                <span class="italic">Updated</span>
              <?php endif; ?>
            </div>
          </div>

          <?php if ($isOwner): ?>
            <div class="flex gap-2">
              <a href="./edit-post.php?id=<?php echo $post['id']; ?>" class="btn-secondary text-sm">
                Edit
              </a>
              <form action="./controllers/delete-post.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this post?');" class="inline">
                <input type="hidden" name="postId" value="<?php echo $post['id']; ?>">
                <button type="submit" class="btn-danger text-sm">
                  Delete
                </button>
              </form>
            </div>
          <?php endif; ?>
        </div>

        <div class="border-t border-gray-200 pt-6">
          <div class="prose prose-lg max-w-none">
            <p class="text-gray-700 whitespace-pre-wrap leading-relaxed">
              <?php echo htmlspecialchars($post['content']); ?>
            </p>
          </div>
        </div>

        <div class="border-t border-gray-200 mt-8 pt-6">
          <a href="./home.php" class="text-gray-600 hover:text-gray-900 text-sm font-medium">
            ← Back to all posts
          </a>
        </div>
      </div>
    </main>
  </div>
</body>

</html>