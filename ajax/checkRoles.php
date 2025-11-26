<?php 
    include("../db_power.php");

    if(isset($_POST['role_id'])){
        $roleId = $_POST['role_id'];
        $query = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE role_id='".addslashes(trim($roleId))."'");
        if(mysqli_num_rows($query)>0){
            echo "1";
        }else{
           echo "0";
        }
    }
?>