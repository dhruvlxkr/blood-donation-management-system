<?php
include("../db_power.php");
function compressImage($source, $destination, $quality) {
    $info = getimagesize($source);

    if ($info['mime'] == 'image/jpeg' || $info['mime'] == 'image/jpg') {
        $image = imagecreatefromjpeg($source);
    } elseif ($info['mime'] == 'image/png') {
        $image = imagecreatefrompng($source);
        imagepalettetotruecolor($image);
    } else {
        return false;
    }

    imagejpeg($image, $destination, $quality);
    imagedestroy($image);
    return true;
}
if (isset($_POST["add_detail"])) {
    if (isset($_FILES["image_zip"]) && $_FILES["image_zip"]["error"] == 0) {
        $zip = new ZipArchive;
        $zipFile = $_FILES["image_zip"]["tmp_name"];
        $extractPath = "../img/";

        if ($zip->open($zipFile) === TRUE) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $entry = $zip->getNameIndex($i);
                $ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));

                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    $filename = basename($entry); 
                    $fileContents = $zip->getFromIndex($i);
                    file_put_contents($extractPath . $filename, $fileContents);
                }
            }
            $zip->close();

      
            $files = scandir($extractPath);
            foreach ($files as $file) {
                if ($file != "." && $file != "..") {
                    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                        $sourcePath = $extractPath . $file;
                        $destinationPath = $extractPath . $file;
                        compressImage($sourcePath, $destinationPath, 60);
                    }
                }
            }

            echo "Images extracted and compressed successfully.<br>";
        } else {
            echo "<script>alert('Image ZIP extraction failed!');</script>";
        }
    }
    if (isset($_FILES["detail_import"]) && $_FILES["detail_import"]["error"] == 0) {
        $file = $_FILES["detail_import"]["tmp_name"];
        $handle = fopen($file, "r");
        $counter = 0;
        $cdate = date('Y-m-d H:i:s');

        while (($data = fgetcsv($handle, 1000, ",")) !== false) {
            if ($counter > 0) { 
                $name = trim($data[0]);
                $mobileno = trim($data[1]);
                $address = trim($data[2]);
                $member_id = trim($data[3]);
                $aadharno = trim($data[4]);
                $imagename = trim($data[5]);
                $bloodgroup = trim($data[6]);
                $dob = trim($data[7]);
                   
                    //$insertpernalQuery = "INSERT INTO personal_detail (name,mobile_no,address,member_id,aadharno,image,bloodgroup,dob,cdate)                                  VALUES ('$name', '$mobileno', '$address', '$member_id', '$aadharno', '$imagename' ,'$bloodgroup','".addslashes($dob)."','$cdate')";
                   // mysqli_query($conn, $insertpernalQuery);
                         
                $check = mysqli_query($conn, "SELECT id FROM personal_detail WHERE mobile_no = '$mobileno'");

                if (mysqli_num_rows($check) > 0) {
              
                    $updateQuery = "UPDATE personal_detail SET 
                        name = '$name',
                        address = '$address',
                        member_id = '$member_id',
                        aadharno = '$aadharno',
                        image = '$imagename',
                        bloodgroup = '$bloodgroup',
                        dob = '$dob'
                        WHERE mobile_no = '$mobileno'";
                    mysqli_query($conn, $updateQuery);
                    $updated++;
                } else {
              
                    $insertQuery = "INSERT INTO personal_detail (name, mobile_no, address, member_id, aadharno, image, bloodgroup, dob, cdate) 
                                    VALUES ('$name', '$mobileno', '$address', '$member_id', '$aadharno', '$imagename', '$bloodgroup', '".addslashes($dob)."', '$cdate')";
                    mysqli_query($conn, $insertQuery);
                    $inserted++;
                }
            }
            $counter++;
        }
        fclose($handle);

        echo "<script>alert('Inserted Successfully');</script>";
        echo "<meta http-equiv='refresh' content='0;URL=../admin.php'>";
    } else {
        echo "<script>alert('File Upload Error! Please Try Again.');</script>";
    }
}
?>
