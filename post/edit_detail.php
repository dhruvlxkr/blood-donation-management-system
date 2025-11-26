<?php
include('../db_power.php');

if(isset($_POST['edit_sbt_form'])){
     $id = $_POST['edit_sbt_form'];
     $name = $_POST['name'];
     $mo_no = $_POST['mobileno'];
     $address = $_POST['address'];
     $memberid = $_POST['memberid'];
     $aadhar = $_POST['aadhar'];
     $bloodgroup = $_POST['bloodgroup'];
     $dob = $_POST['dob'];
     $cdate= date('Y-m-d H:i:s');
     $filename = $_FILES['image']['name'];
     $tmpfile = $_FILES['image']['tmp_name'];
     $folder = "../img/".$filename;
     $folder1='';

     if(!empty($filename)){
      if(move_uploaded_file($tmpfile, $folder)){
        $folder1 = $filename;
      }
     
      $query = mysqli_query($conn,"UPDATE personal_detail SET name='$name',mobile_no='$mo_no',address='$address',member_id='$memberid',aadharno='$aadhar',image='$folder1',bloodgroup='$bloodgroup',dob='".addslashes($dob)."',cdate='$cdate' WHERE id = '$id'");
  } else {
     
    $query = mysqli_query($conn,"UPDATE personal_detail SET name='$name',mobile_no='$mo_no',address='$address',member_id='$memberid',aadharno='$aadhar',bloodgroup='$bloodgroup',dob='".addslashes($dob)."',cdate='$cdate' WHERE id = '$id'");
  }
     
    
     
     if($query){?>
     <script>alert('Data Updated Successfully!');</script>
       <meta http-equiv="refresh" content="0; url=../admin.php?action=dashboard">
     <?php }else{ ?>
        <script>alert('Not Update Updated Successfully!');</script>
        <meta http-equiv="refresh" content="0; url=../admin.php?action=edit_detail">
<?php }}
?>