<?php

use App\Core\View;

function redirect($path)
{
  //echo APP_URL. '/' . $path . " not found";
  //header('Location: ' . APP_URL . '/' . $path);
  View::render("404");
  die;
}

function back() {
  header('Location: ' . $_SERVER['HTTP_REFERER']);
}
