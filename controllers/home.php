<?php

require_once "../oop/Database.php";
require_once "../oop/Post.php";

use oop\Post;

$class = new Post();

$class->list();
