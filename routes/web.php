<?php

use App\Controllers\HomeController;
use App\Core\Router;
use App\Core\View;

Router::get('/hello', function() {
  View::render('home');
});

Router::get('/', [new HomeController, "index"]);