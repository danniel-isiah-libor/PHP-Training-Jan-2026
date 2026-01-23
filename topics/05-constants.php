<?php
// === Constants ===

echo '<hr><h3>Constants</h3>';

// Defining constants using define()
define('DOMAIN_NAME', 'example.com');

// Defining constants using const keyword (compile-time)
const SITE_NAME = 'learnphp.com';

// Accessing constants (No $ symbol required)
var_dump(DOMAIN_NAME);
echo '<br />';
echo SITE_NAME;
echo '<br />';

// Magic Constants
// __LINE__ returns the current line number of the file
var_dump(__LINE__);
echo '<br />';
?>
