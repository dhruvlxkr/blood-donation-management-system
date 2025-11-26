<?php
    include('../db_power.php');
    $sel=mysqli_query($conn,"SELECT * from tbl_role WHERE status='Active' and role like '".$_POST['role']."' ");
    if(mysqli_num_rows($sel)>0){
        echo '1';
    } else { 
        echo '0';
    }
    ?>