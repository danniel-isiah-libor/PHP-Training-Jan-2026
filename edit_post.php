<?php
session_start();

require_once "./oop/Database.php";
require_once "./oop/Post.php";

use oop\Post;

$title = "Edit Post";
$errors = (!isset($_SESSION['errors'])) ? [] : $_SESSION['errors'];
unset($_SESSION['errors']);

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: home.php");
    exit;
}

$postClass = new Post();
$post = $postClass->show($id);

// Check if post exists and belongs to user
if (!$post || !isset($_SESSION['user']) || $post['user_id'] != $_SESSION['user']['id']) {
    header("Location: home.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<?php require __DIR__ . "/components/head.php"; ?>

<body class="h-full">
    <div class="min-h-full">
        <?php
        $attribute = [
            'title' => $title
        ];
        require_once "./components/header.php";
        ?>

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <?php
                require_once "./components/edit_post.php";
                ?>
            </div>
        </main>
    </div>
</body>

</html>
