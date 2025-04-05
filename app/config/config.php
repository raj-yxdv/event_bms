<?php

// Correct the app path definition by using the base '/' path
$appPath = 'http://localhost/admin/' ; 
// print_r($appPath);
// Define the base URL for web access
define('APP_URL', $appPath);
define('CSS_URL', APP_URL . 'css');
define('JS_URL', APP_URL . 'js');
define('IMG_URL', APP_URL . 'assets/img/');
define('PAGE_URL', APP_URL . 'views');
define('CONTROLLER_URL', APP_URL . 'app/controller');

// print_r(CSS_URL);
// print_r(CONTROLLER_URL)
?>