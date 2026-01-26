<!DOCTYPE html>
<html lang="en">

<?php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: ./login.php");
  exit();
}

$title = "Create Post";
require "./components/head.php";
$user = $_SESSION['user'];
$errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
$success = isset($_SESSION['success']) ? $_SESSION['success'] : '';
unset($_SESSION['errors'], $_SESSION['success']);
?>

<body>
  <div class="min-h-screen">
    <?php
    $attribute = ['title' => 'Create Post'];
    require("./components/header.php");
    ?>

    <main class="max-w-2xl mx-auto px-4 py-12">
      <div class="card p-8">
        <h2 class="text-3xl font-semibold mb-2">Create New Post</h2>
        <p class="text-gray-500 mb-8">Share your thoughts with the community</p>

        <?php if ($success): ?>
          <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6">
            <?php echo htmlspecialchars($success); ?>
          </div>
        <?php endif; ?>

        <form action="./controllers/create-post.php" method="POST">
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
              value="<?php echo isset($_POST['postTitle']) ? htmlspecialchars($_POST['postTitle']) : ''; ?>">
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
              placeholder="Write your post content here..."><?php echo isset($_POST['postContent']) ? htmlspecialchars($_POST['postContent']) : ''; ?></textarea>
            <?php if (isset($errors['content'])): ?>
              <p class="text-red-500 text-sm mt-1"><?php echo $errors['content']; ?></p>
            <?php endif; ?>
          </div>

          <div class="flex gap-3">
            <button type="submit" class="btn-primary cursor-pointer">
              Publish Post
            </button>
            <a href="./home.php" class="btn-secondary">
              Cancel
            </a>
          </div>
        </form>
      </div>
    </main>
  </div>
</body>

</html>