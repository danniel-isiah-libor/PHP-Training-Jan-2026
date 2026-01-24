<?php
// Page configuration
$pageTitle = 'PHP Training - Topics Overview';

// Include the HTML Header
include 'includes/header.php';

// === PHP Training Modules ===
// The following modules cover different aspects of PHP basics.

// Topics configuration using associative array
$topics = [
    ['file' => '01-variables.php', 'title' => 'Variables & Data Types'],
    ['file' => '02-arrays.php', 'title' => 'Arrays'],
    ['file' => '03-strings.php', 'title' => 'String Manipulation'],
    ['file' => '04-numbers.php', 'title' => 'Numbers & Math'],
    ['file' => '05-constants.php', 'title' => 'Constants'],
    ['file' => '06-conditionals.php', 'title' => 'Control Structures (If/Else)'],
    ['file' => '07-switch.php', 'title' => 'Switch Case'],
    ['file' => '08-loops.php', 'title' => 'PHP Loops'],
    ['file' => '09-functions.php', 'title' => 'PHP Functions'],
    ['file' => '10-scopes.php', 'title' => 'Variable Scope']
];

// Include topic files dynamically
foreach ($topics as $topic) {
    include 'topics/' . $topic['file'];
}

// Include the HTML Footer
include 'includes/footer.php';
