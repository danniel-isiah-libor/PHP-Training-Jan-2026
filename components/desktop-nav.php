<?php
$active = "bg-gray-950/50 text-white";
$inactive = "text-gray-300 hover:bg-white/5 hover:text-white";
?>

<div class="hidden md:block">
    <div class="ml-10 flex items-baseline space-x-4">
        <!-- Current: "bg-gray-950/50 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
        <a href="./home.php" aria-current="page"
            class="<?php echo $currentPage === 'home' ? $active : $inactive ?> rounded-md px-3 py-2 text-sm font-medium">Home</a>
        <a href="./profile.php" aria-current="page"
            class="<?php echo $currentPage === 'profile' ? $active : $inactive ?> rounded-md px-3 py-2 text-sm font-medium">Profile</a>
        <a href="./logout.php" aria-current="page"
            class="<?php echo $currentPage === 'logout' ? $active : $inactive ?> rounded-md px-3 py-2 text-sm font-medium">Logout</a>
    </div>
</div>
