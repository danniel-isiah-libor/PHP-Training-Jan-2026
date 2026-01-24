<?php
// Page configuration
$pageTitle = 'Register';
$pageConfig = [
    'title' => 'Register',
    'description' => 'Create your new account'
];

// Form fields configuration using associative arrays
$formFields = [
    [
        'label' => 'First Name',
        'type' => 'text',
        'name' => 'first_name',
        'id' => 'first_name',
        'colSpan' => 'col-span-12 md:col-span-6',
        'required' => true,
        'placeholder' => 'Enter your first name'
    ],
    [
        'label' => 'Last Name',
        'type' => 'text',
        'name' => 'last_name',
        'id' => 'last_name',
        'colSpan' => 'col-span-12 md:col-span-6',
        'required' => false,
        'placeholder' => 'Enter your last name'
    ],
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
    ],
    [
        'label' => 'Confirm Password',
        'type' => 'password',
        'name' => 'confirm_password',
        'id' => 'confirm_password',
        'colSpan' => 'col-span-12 md:col-span-6',
        'required' => true,
        'placeholder' => 'Confirm your password'
    ]
];

// Button configuration
$buttonConfig = [
    'text' => 'Register',
    'type' => 'submit',
    // 'action' => 'login.php',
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
        if (isset($_SESSION['registration_error'])) {
            echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">';
            echo htmlspecialchars($_SESSION['registration_error']);
            echo '</div>';
            unset($_SESSION['registration_error']);
        }
        ?>

        <form action="controllers/register.php" method="POST">
            <div class="grid grid-cols-12 gap-4">

                <?php
                // Render form fields using associative arrays
                foreach ($formFields as $field) {
                    include 'components/input-field.php';
                }
                ?>

                <div class="col-span-12">
                    <p>Already registered? <a class="text-indigo-700" href="login.php">Login now.</a></p>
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