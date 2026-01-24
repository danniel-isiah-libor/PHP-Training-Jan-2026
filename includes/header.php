<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>PHP Training - <?php echo $pageTitle ?? 'Home'; ?></title>
</head>

<body class="bg-gray-100">
    <!-- Navigation Header -->
    <header class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4 max-w-7xl">
            <div class="grid grid-cols-12 gap-4 items-center py-4">
                <div class="col-span-6 md:col-span-3">
                    <h1 class="text-2xl font-bold">PHP Training</h1>
                </div>
                <nav class="col-span-6 md:col-span-9">
                    <ul class="flex justify-end space-x-6">
                        <li><a href="home.php" class="hover:text-blue-200 transition-colors">Home</a></li>
                        <li><a href="index.php" class="hover:text-blue-200 transition-colors">Topics</a></li>
                        <li><a href="register.php" class="hover:text-blue-200 transition-colors">Register</a></li>
                        <li><a href="profile.php" class="hover:text-blue-200 transition-colors">Profile</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>