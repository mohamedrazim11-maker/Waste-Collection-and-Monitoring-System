<?php
session_start();

include '../db.php';
$username = $_POST['username'];
$password = $_POST['password'];

$validUsername = 'admin';
$validPassword = 'admin123';

if ($username == $validUsername) {

  if ($password == $validPassword) {


    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_login_at'] = date('Y-m-d H:i:s');
    header('Location: dashboard.php');
    exit();
  } else {
    header('Location: ad_login.php?msg=pwd');
    exit();
  }
} else {
  header('Location: ad_login.php?msg=usr');
  exit();
}
