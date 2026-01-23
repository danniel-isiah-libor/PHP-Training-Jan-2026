<?php

function halfPyramid(int $rows): void
{
    $result = '';
    for ($i = 1; $i <= $rows; $i++) {
        echo $result .= '*';
        echo '<br>';
    }
}
