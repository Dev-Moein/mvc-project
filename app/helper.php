<?php
 
function redirect($page,$session = []){
        $_SESSION[key($session)] = $session[key($session)];
        header("Location:" .URL_ROOT. $page);
        exit;
}
function isloggedin(){
        return isset($_SESSION['user_id']);
}