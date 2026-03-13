<?php

function validateNumber($num){
    return is_numeric($num) && $num >= 0;
}

function redirectPage($url){
    header("Location: $url");
    exit();
}

function checkLogin(){
    session_start();

    if(!isset($_SESSION['user'])){
        header("Location: login.php");
        exit();
    }
}
?>