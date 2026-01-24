<?php
http_response_code(404);

$pageConfig = [
    'title' => '404 - Page Not Found',
    'description' => 'The page you are looking for does not exist'
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title><?php echo $pageConfig['title']; ?></title>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="max-w-lg w-full text-center">
            <div class="mb-8">
                <h1 class="text-9xl font-bold text-blue-500">404</h1>
                <div class="text-6xl font-bold text-gray-800 mt-4">Oops!</div>
            </div>

            <h2 class="text-3xl font-semibold text-gray-800 mb-4">Page Not Found</h2>
            <p class="text-gray-600 text-lg mb-8">
                The page you are looking for might have been removed, had its name changed,
                or is temporarily unavailable.
            </p>

            <div class="space-y-4">
                <a href="index.php"
                    class="inline-block w-full sm:w-auto bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 shadow-md hover:shadow-lg">
                    Go to Homepage
                </a>
                <button onclick="history.back()"
                    class="inline-block w-full sm:w-auto bg-gray-500 hover:bg-gray-600 text-white font-semibold py-3 px-8 rounded-lg transition duration-200 shadow-md hover:shadow-lg ml-0 sm:ml-4 mt-4 sm:mt-0">
                    Go Back
                </button>
            </div>

            <div class="mt-12 text-gray-500">
                <p class="text-sm">Error Code: 404</p>
            </div>
        </div>
    </div>
</body>

</html>