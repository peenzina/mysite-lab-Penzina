<?php
ini_set ("session.use_trans_sid", true);
session_start();
include ('../lib/connect.php');
include ('../lib/function_global.php');

$regged = false;
$regged_error = false;

if (isset($_POST['GO'])) {
    $correct = registrationCorrect($link);
    if ($correct) { 
        $login = $_POST['login'];
        $password = $_POST['password1'];
        if (isset($_POST['adm']))
            $adm = 1; 
        else 
            $adm = 0;
        $salt = mt_rand(100, 999);
        $tm = time();
        $password = md5(md5($password).$salt);
        
        if (mysqli_query($link, "INSERT INTO users (login, password, salt, prava, last_act, online, reg_date) 
                                 VALUES ('".$login."', '".$password."', '".$salt."', '".$adm."', 0, 0, '".$tm."')")) {
            $regged = true;
        }        
    } else {
        $regged_error = true;
    }
} else {
    if (isset($_GET['isset_login'])) {
        checkLogin($link);
        exit();
    }
}

include_once ("template/registration.php");
?>