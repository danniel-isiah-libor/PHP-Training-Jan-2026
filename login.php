<?php
// Page configuration
$pageTitle = 'Login';
$pageConfig = [
    'title' => 'Login',
    'description' => 'Sign in to your account'
];

// Form fields configuration using associative arrays
$formFields = [
    [
        'label' => 'Email',
        'type' => 'email',
        'name' => 'email',
        'id' => 'email',
        'colSpan' => 'col-span-12',
        'required' => true,
        'placeholder' => 'Enter your email'
    ],
    [
        'label' => 'Password',
        'type' => 'password',
        'name' => 'password',
        'id' => 'password',
        'colSpan' => 'col-span-12 md:col-span-6',
        'required' => true,
        'placeholder' => 'Enter your password'
    ]
];

// Button configuration
$buttonConfig = [
    'text' => 'Login',
    'type' => 'submit',
    'action' => 'home.php',
    'colSpan' => 'col-span-12'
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

        <?php
        // Page header component
        $pageHeader = [
            'title' => $pageConfig['title'],
            'subtitle' => $pageConfig['description'] ?? ''
        ];
        include 'components/page-header.php';
        session_start();
        $errors = isset($_SESSION['errors']) ? $_SESSION['errors'] : [];
        session_destroy();
        ?>

        <form action="" method="POST">
            <div class="grid grid-cols-12 gap-4">

                <?php
                // Render form fields using associative arrays
                foreach ($formFields as $field) {
                    include 'components/input-field.php';
                }
                ?>

                <div class="col-span-12">
                    <p>Haven't registered? <a class="text-indigo-700" href="register.php">Register now!</a></p>
                </div>

                <?php
                // Render button component
                $button = $buttonConfig;
                include 'components/button.php';
                ?>

            </div>
        </form>
    </div>

</body>

</html>