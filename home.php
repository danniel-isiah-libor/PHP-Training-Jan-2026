<!DOCTYPE html>
<html lang="en" class="h-full bg-white-800">

<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /login.php");
    die();
}

require_once "./oop/Database.php";
require_once "./oop/Post.php";

$class = new Post();
$posts = $class->list();

$title = "Home";
require_once "./components/head.php";
?>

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
                <div class="bg-gray-900 py-24 sm:py-32">
                    <div class="mx-auto max-w-7xl px-6 lg:px-8">
                        <div class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 lg:mx-0 lg:max-w-none lg:grid-cols-3">

                            <?php foreach ($posts as $post) { ?>

                                <article class="flex max-w-xl flex-col items-start justify-between">
                                    <div class="flex items-center gap-x-4 text-xs">
                                        <time datetime="2020-03-16" class="text-gray-400"><?php echo $post['updated_at']; ?></time>
                                    </div>
                                    <div class="group relative grow">
                                        <h3 class="mt-3 text-lg/6 font-semibold text-white group-hover:text-gray-300">
                                            <a href="/show-post.php/?id=<?php echo $post['id']; ?>">
                                                <span class="absolute inset-0"></span>
                                                <?php echo $post['title']; ?>
                                            </a>
                                        </h3>
                                        <p class="mt-5 line-clamp-3 text-sm/6 text-gray-400" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; width: 250px;">
                                            <?php echo $post['body']; ?>
                                        </p>
                                    </div>
                                    <div class="relative mt-8 flex items-center gap-x-4 justify-self-end">
                                        <img src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-10 rounded-full bg-gray-800" />
                                        <div class="text-sm/6">
                                            <p class="font-semibold text-white">
                                                <a href="#">
                                                    <span class="absolute inset-0"></span>
                                                    <?php echo $post['first_name'] . " " . $post['last_name']; ?>
                                                </a>
                                            </p>
                                            <p class="text-gray-400"><?php echo $post['email']; ?></p>
                                        </div>
                                    </div>
                                </article>

                            <?php } ?>

                        </div>
                    </div>
                </div>
            </div>

            <?php
            require __DIR__ . '/vendor/autoload.php';

            use GuzzleHttp\Client;

            $client = new Client();

            $breed = 'beagle';

            $response = $client->request('GET', "https://dog.ceo/api/breed/$breed/images/random");

            $body = $response->getBody();

            $content = $body->getContents();

            $json = json_decode($content);

            $picture = $json->message;
            ?>

            <img src="<?php echo $picture; ?>">
        </main>
    </div>
</body>

</html>