<?php
$active = "bg-gray-950/50 text-white";
$inactive = "text-gray-300 hover:bg-white/5 hover:text-white";
?>

<div class="space-y-1 px-2 pt-2 pb-3 sm:px-3">
    <!-- Current: "bg-gray-950/50 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
    <a href="./home.php" aria-current="page" class="<?php echo $currentPage === 'home' ? $active : $inactive ?>
        block rounded-md px-3 py-2 text-base font-medium">Home</a>
    <a href="./profile.php" class="<?php echo $currentPage === 'profile' ? $active : $inactive ?>
        block rounded-md px-3 py-2 text-base font-medium">Profile</a>
    <a href="./logout.php" class="<?php echo $currentPage === 'logout' ? $active : $inactive ?>
        block rounded-md px-3 py-2 text-base font-medium">Logout</a>
</div>
