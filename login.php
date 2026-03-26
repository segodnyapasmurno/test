<?php
    session_start();
    include("db.php");
    $login = $_POST['login'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    /*$query = mysqli_query($db, "SELECT * FROM 'userss' WHERE 'login' = '{$login}'");*/
?>