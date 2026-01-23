<?php

echo '<hr /><h3>Switch Case</h3>';

$country = 'US';
switch ($country) {
    case 'AU':
        echo 'Australia';
        break;
    case 'US':
        echo 'United States';
        break;
    case 'PH':
        echo 'Philippines';
        break;
    default:
        echo 'Unknown Country';
        break;
}
?>
