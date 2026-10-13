<?php

require_once $_SERVER['DOCUMENT_ROOT'] . "/CRUD_YT/auth/auth.php";

if(Auth::estaAutenticado()){
    Auth::logout();
} else {
    header("Location: /CRUD_YT/views/login.php");
    exit();
}