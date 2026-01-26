<?php

require_once '../oop/Database.php';
require_once '../oop/Post.php';

$class = new Post();

$class->formInitialize()->create();
