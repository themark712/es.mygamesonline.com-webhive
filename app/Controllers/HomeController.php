<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;
use App\Models\User;

class HomeController extends Controller
{
  public function index()
  {
    // echo '<pre>';
    // //print_r(User::all());
    // //print_r(User::find(3));
    
    // $users = new User;
    
    // // print_r($users->where('id', '<', 10)
    // //   ->where('email', 'like', 'pr%')
    // //   ->get());

    // print_r($users->where('id', '>', 5)
    //   ->orderBy('Email', 'DESC')
    //   ->limit(2)
    //   ->offset(1)
    //   ->get());

   View::render("home");
  }
}
