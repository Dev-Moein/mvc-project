<?php
namespace app\controllers;
use app\views\Viewer;
class HomeController
{
    public function index()
    {
       $title="moein.ir";
    //    $_SESSION['success']= "success message";
       $_SESSION['error']= "error message";
       $viewer=new Viewer();
       $viewer->render('/home/index.php',['title'=>$title]);
       

    }
}
