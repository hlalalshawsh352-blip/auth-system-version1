<?php
require_once "../app/cor/Controller.php";
// require_once "app/cor/Controller.php"

class TestController extends \Controller
{
    public function index()
    {
        echo "<h1> Router & Core are working perfectly!</h1>";
    }
}
