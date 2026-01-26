<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$title = "View Post";
require_once "./oop/Database.php";
require_once "./oop/Post.php";

use oop\Post;

if (!isset($_GET['id'])) {
    header("Location: home.php");
    exit;
}

$postId = $_GET['id'];
$postClass = new Post();
$post = $postClass->show($postId);

?>
<!DOCTYPE html>
<html lang="en">
<?php require_once "./components/head.php"; ?>

<body class="h-full bg-gray-100">

    <div class="min-h-full">
        <?php
        $attribute = [
            'title' => $title
        ];
        require_once "./components/header.php";
        ?>

        <main class="py-10">
            <?php require_once "./components/view_post.php"; ?>
        </main>
    </div>

    <script>
        function confirmDelete(postId) {
            if (confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
                window.location.href = './controllers/delete_post.php?id=' + postId;
            }
        }
    </script>
</body>

</html>