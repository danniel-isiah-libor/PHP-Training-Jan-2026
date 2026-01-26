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

$title = "Edit Post";
require "./components/head.php";

$user = $_SESSION['user'];
$postId = $_GET['id'] ?? null;
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
unset($_SESSION['errors']);

if (!$postId) {
  header("Location: ./home.php");
  exit();
}

$postObj = new oop\Post();
$post = $postObj->getPostById($postId);

if (!$post || $post['user_id'] != $user['id']) {
  header("Location: ./home.php");
  exit();
}
?>

<body>
  <div class="min-h-screen">
    <?php
    $attribute = ['title' => 'Edit Post'];
    require("./components/header.php");
    ?>

    <main class="max-w-2xl mx-auto px-4 py-12">
      <div class="card p-8">
        <h2 class="text-3xl font-semibold mb-2">Edit Post</h2>
        <p class="text-gray-500 mb-8">Update your post content</p>

        <form action="./controllers/edit-post.php" method="POST">
          <input type="hidden" name="postId" value="<?php echo $post['id']; ?>">

          <div class="mb-6">
            <label for="postTitle" class="block text-sm font-medium text-gray-700 mb-2">
              Post Title
            </label>
            <input
              type="text"
              id="postTitle"
              name="postTitle"
              class="w-full"
              placeholder="Enter your post title"
              value="<?php echo htmlspecialchars($post['title']); ?>">
            <?php if (isset($errors['title'])): ?>
              <p class="text-red-500 text-sm mt-1"><?php echo $errors['title']; ?></p>
            <?php endif; ?>
          </div>

          <div class="mb-6">
            <label for="postContent" class="block text-sm font-medium text-gray-700 mb-2">
              Content
            </label>
            <textarea
              id="postContent"
              name="postContent"
              rows="8"
              class="w-full"
              placeholder="Write your post content here..."><?php echo htmlspecialchars($post['content']); ?></textarea>
            <?php if (isset($errors['content'])): ?>
              <p class="text-red-500 text-sm mt-1"><?php echo $errors['content']; ?></p>
            <?php endif; ?>
          </div>

          <div class="flex gap-3">
            <button type="submit" class="btn-primary cursor-pointer">
              Update Post
            </button>
            <a href="./view-post.php?id=<?php echo $post['id']; ?>" class="btn-secondary">
              Cancel
            </a>
          </div>
        </form>
      </div>
    </main>
  </div>
</body>

</html>