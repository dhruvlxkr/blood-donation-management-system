<?php
session_start();
$dbhost = "localhost";
 $dbuser = "root";
 $dbpass = "";
 $db = "blood _donation";
 date_default_timezone_set('Asia/Kolkata');
 
$cn= $conn = mysqli_connect($dbhost, $dbuser, $dbpass,$db);
 if(!$conn){
   die('Could not Connect My Sql:');
}


?>



