<?php
include('../db_power.php');

if(isset($_POST['donor_sub'])){
    $tono = $_POST['tono'];
    $cdate = date("Y-m-d H:i:s");

    for($i = 1; $i <= $tono; $i++) {
        if(empty($_POST['name'.$i])) continue;

        $name = $_POST['name'.$i];
        $mobile = $_POST['mobile'.$i];
        $address = $_POST['address'.$i];
        $memberid = $_POST['memberid'.$i];
        $aadharno = $_POST['aadharno'.$i];
        $dob = $_POST['dob'.$i];
        $bloodgroup = $_POST['bloodgroup'.$i];

        // 🛠️ Correct image handling
        $targetPath = "";
        $imgIndex = $i - 1; // image array starts from 0
        if(isset($_FILES['image']['name'][$imgIndex]) && $_FILES['image']['error'][$imgIndex] == 0){
            $uploadDir = "../img/";
            $imageName = time().'_'.$i.'_'.basename($_FILES['image']['name'][$imgIndex]);
            $targetPath = $uploadDir . $imageName;
            move_uploaded_file($_FILES['image']['tmp_name'][$imgIndex], $targetPath);
        }

        $query = mysqli_query($conn, "INSERT INTO personal_detail 
        (name, mobile_no, address, member_id, aadharno, dob, image, bloodgroup, cdate, status) 
        VALUES ('".addslashes($name)."','$mobile','".addslashes($address)."','".addslashes($memberid)."','$aadharno','$dob','$targetPath','".addslashes($bloodgroup)."','$cdate','Active')");

        if(!$query){
            echo "Error inserting record $i: " . mysqli_error($conn);
        }
    }

    echo "<script>alert('Donors inserted successfully!'); </script><meta http-equiv='refresh' content='0;URL=../admin.php'>";
}
?>
