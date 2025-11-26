<?php


unset($_SESSION["user_type"]);
unset($_SESSION["login_id"]);
unset($_SESSION['user_id']);

session_destroy();

header("Location:index.php");
?>