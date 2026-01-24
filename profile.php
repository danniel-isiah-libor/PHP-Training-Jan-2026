<?php

// Session...
session_start();

// Get session...
$user = $_SESSION['user'] ?? null;

// Redirect to register if no user data
if (!$user) {
    header("Location: register.php");
    exit();
}

// Display profile info...
$firstName = htmlspecialchars($user['first_name']);
$lastName = htmlspecialchars($user['last_name']);
$email = htmlspecialchars($user['email']);

// Page configuration
$pageConfig = [
    'title' => 'Profile',
    'description' => 'Your profile information'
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

<body class="bg-gray-100 py-8">
    <div class="container mx-auto px-4 max-w-7xl">
        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-8 mt-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-6"><?php echo $pageConfig['title']; ?></h1>
            <p class="text-gray-600 mb-8"><?php echo $pageConfig['description']; ?></p>

            <div class="space-y-4">
                <div class="border-b pb-4">
                    <label class="text-sm font-semibold text-gray-600 uppercase">First Name</label>
                    <p class="text-lg text-gray-800 mt-1"><?php echo $firstName; ?></p>
                </div>

                <div class="border-b pb-4">
                    <label class="text-sm font-semibold text-gray-600 uppercase">Last Name</label>
                    <p class="text-lg text-gray-800 mt-1"><?php echo $lastName; ?></p>
                </div>

                <div class="border-b pb-4">
                    <label class="text-sm font-semibold text-gray-600 uppercase">Email</label>
                    <p class="text-lg text-gray-800 mt-1"><?php echo $email; ?></p>
                </div>
            </div>

            <div class="mt-8">
                <a href="register.php" class="inline-block bg-blue-500 hover:bg-blue-600 text-white font-semibold py-2 px-6 rounded-lg transition duration-200">
                    Back to Register
                </a>
            </div>
        </div>
    </div>

</body>

</html>