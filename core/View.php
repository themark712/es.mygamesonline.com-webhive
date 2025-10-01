<?php

namespace App\Core;

class View
{
  public static function render($name, $data = [])
  {
    $filename = '../app/Views/' . $name . '.view.php';

    require '../app/Views/_inc/header.php';
    if (file_exists($filename)) {
      if (!empty($data)) {
        extract($data);
      }
      require $filename;
    } else {
      redirect($filename);
    }

    require '../app/Views/_inc/footer.php';
  }
}
