<?php 
include("../db_power.php");
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['user_donate'])) {
    $user_id = $_POST['user_id'];
    $hospital_name = $_POST['hospital_name'];
    $bloodgroup = $_POST['bloodgroup'];
    $donatedate = $_POST['donated_date'];
    $bloodtype = isset($_POST['blood_type'])?$_POST['blood_type']:'';
    $cdate = date('Y-m-d H:i:s');
    $filename = $_FILES['donated_image']['name'];
    $tempfile = $_FILES['donated_image']['tmp_name'];
    $folder  = "../img/".$filename;
    move_uploaded_file($tempfile,$folder);

 $check = mysqli_query($conn, "SELECT bloodgroup FROM personal_detail WHERE id = '$user_id'");
    $fetch = mysqli_fetch_assoc($check);
    if (empty($fetch['bloodgroup']) && !empty($bloodgroup)) {
        mysqli_query($conn, "UPDATE personal_detail SET bloodgroup = '" . addslashes($bloodgroup) . "' WHERE id = '$user_id'");
    }
    $query  = mysqli_query($conn,"INSERT INTO donation_detail(hospital_name,personal_id,blood_group,img,donated_date,blood_type,cdate,status) VALUES ('".addslashes($hospital_name)."','$user_id','".addslashes($bloodgroup)."','".addslashes($folder)."','".addslashes($donatedate)."','".addslashes($bloodtype)."','$cdate','Active')");
   
    if($query){?>
        <!--<script>alert('Donor Data Inserted Successfully!');</script>-->
          <meta http-equiv="refresh" content="0; url=../production/thankyou.php">
        <?php }else{ ?>
           <script>alert('Not Inserted !');</script>
           <meta http-equiv="refresh" content="0; url=../production/user_dashboard.php">
   <?php }}
   ?>