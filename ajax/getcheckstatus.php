<?php 
include("../db_power.php");
$name=$_POST['table_name'];
if(isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];
    $name=$_POST['table_name'];
   
        $getstatus=mysqli_query($conn,"SELECT status from $name where id='$id'");
        $getstatus1=mysqli_fetch_array($getstatus,MYSQLI_ASSOC);
        if($getstatus1['status']=='Active'){
           
            $updatestatus=mysqli_query($conn,"UPDATE $name set status='Deactive' where id='$id'");
        }else {
            $updatestatus=mysqli_query($conn,"UPDATE $name set status='Active' where id='$id'");
        }
        if($updatestatus){
            echo '1';
        }else {
            echo '0';
        }
        
}
?>