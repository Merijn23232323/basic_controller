<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
 public function Index()
{
return view("home");
}
 public function Contact()
{
return view("contact");
}
 public function About_us()
{
return view("about_us");
}
 public function Our_team()
{
return view("our_team");
}
}

