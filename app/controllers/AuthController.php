<?php
namespace app\controllers;
class AuthController 
{
protected function authorize(){
    if(!isloggedin()){
         redirect("/users/login-form", ['error' => "you do not have permission to access this page, please log in"]);
    }
}

}