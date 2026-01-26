<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php"); // adjust path
    exit();
}

require_once "./oop/Database.php";
require_once "./oop/Post.php";

$title = "Show Post";

// Get post ID from URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    die("Invalid post ID.");
}

// Instantiate Post class
$postClass = new \oop\Post();

// Fetch post with author info
$post = $postClass->show($id);
if (!$post) {
    die("Post not found.");
}

require "./components/head.php";
?>

<body class="h-full">
    <div class="min-h-full">
        <?php
        $attribute = ['title' => $title];
        require_once "./components/header.php";
        ?>

        <main>
            <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                <?php if ($post['user_id'] === $_SESSION['user']['id']) { ?>
                    <a href="edit-post.php?id=<?php echo $post['id']; ?>" class="flex w-full justify-center rounded-md bg-indigo-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Edit</a>
                    <a href="controllers/delete-post.php?id=<?php echo $post['id']; ?>" class="flex w-full justify-center rounded-md bg-red-500 px-3 py-1.5 text-sm/6 font-semibold text-white hover:bg-red-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Delete</a>
                <?php } ?>

                <section class="relative isolate overflow-hidden bg-gray-900 px-6 py-24 sm:py-32 lg:px-8">
                    <div class="absolute inset-0 -z-10 bg-[radial-gradient(45rem_50rem_at_top,var(--color-indigo-500),transparent)] opacity-10"></div>
                    <div class="absolute inset-y-0 right-1/2 -z-10 mr-16 w-[200%] origin-bottom-left skew-x-[-30deg] bg-gray-900 shadow-xl ring-1 shadow-indigo-500/5 ring-white/5 sm:mr-28 lg:mr-0 xl:mr-16 xl:origin-center"></div>
                    <div class="mx-auto max-w-2xl lg:max-w-4xl text-center">
                        <h1 class="text-white text-4xl font-bold text-center"><?php echo htmlspecialchars($post['title']); ?></h1>

                        <small class="inline-block mt-2 text-gray-400 text-center">
                            <?php echo date('Y-M-d h:i a', strtotime($post['updated_at'])); ?>
                        </small>

                        <figure class="mt-10">
                            <blockquote class="text-center text-xl/8 font-semibold text-white sm:text-2xl/9">
                                <p style="overflow-wrap: break-word;"><?php echo nl2br(htmlspecialchars($post['body'])); ?></p>
                            </blockquote>
                            <figcaption class="mt-10">
                                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="mx-auto size-10 rounded-full" />
                                <div class="mt-4 flex items-center justify-center space-x-3 text-base">
                                    <div class="font-semibold text-white"><?php echo htmlspecialchars($post['first_name'] . ' ' . $post['last_name']); ?></div>
                                    <svg viewBox="0 0 2 2" width="3" height="3" aria-hidden="true" class="fill-white">
                                        <circle r="1" cx="1" cy="1" />
                                    </svg>
                                    <div class="text-gray-400"><?php echo htmlspecialchars($post['email']); ?></div>
                                </div>
                            </figcaption>
                        </figure>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>

</html>