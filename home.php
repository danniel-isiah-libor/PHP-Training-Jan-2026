<!DOCTYPE html>
<html lang="en">

<?php
session_start();

if (!isset($_SESSION['user'])) {
  header("Location: ./login.php");
}
$title = "Home";

require "./components/head.php";
$user = isset($_SESSION['user']) ? $_SESSION['user'] : null;

?>

<body>
  <div class="min-h-full">
    <?php
    $attribute = [
      'title' => 'Home',
    ];

    require("./components/header.php");
    ?>

    <main>
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex items-center justify-center">
          <p class="text-gray-800 text-md font-bold">Name: <?php echo $user['first_name'] . " " . $user['last_name'] ?></p>
        </div>
        <div class="flex items-center justify-center">
          <p class="text-gray-800 text-md">Email: <?php echo $user['email'] ?></p>
        </div>
      </div>
    </main>
  </div>
</body>

</html>