<?php
session_start();

$_SESSION = [];

session_destroy();

header("Location: /Techstore/admin_login.php");
exit();
?>