<?php 
    include("../db_power.php");
    if($_SESSION['login_id']==1){
        $query = mysqli_query($conn, "SELECT * FROM tbl_role where status='Active' and role!='Admin'");
    }else{
        $query = mysqli_query($conn, "SELECT * FROM tbl_role WHERE id!='1' and status='Active' and role!='Admin'");
    }
    ?>
    <option value="">Select Role</option>
    <?php
    while($row = mysqli_fetch_assoc($query)){
        ?>
        <option value="<?=$row['id'];?>"><?=$row['role'];?></option>
        <?php
    }
?>