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
                $bloodgroup = trim($data[2]);
                $hospital = trim($data[3]);
                $hospitaladdress = trim($data[4]);
                $donationdate = trim($data[5]);
                $imagename = trim($data[6]);
                $bloodtype = trim($data[7]);

               
                $querycheck = mysqli_query($conn, "SELECT id,name,bloodgroup FROM personal_detail WHERE mobile_no='$mobileno'");
                
                if ($row = mysqli_fetch_array($querycheck)) {
                    $personal_id = $row['id'];
                    if($row['bloodgroup']==''){
                          $querycheck = mysqli_query($conn, "update personal_detail set bloodgroup='$bloodgroup' WHERE id='$personal_id'");
                        }
                         if($row['name']==''){
                          $querycheck = mysqli_query($conn, "update personal_detail set name='$name' WHERE id='$personal_id'");
                        }
                    
                } else {
                   
                    $insertPerson = "INSERT INTO personal_detail (name, mobile_no, cdate, status) 
                                     VALUES ('".addslashes($name)."', '".addslashes($mobileno)."', '$cdate', 'Active')";
                    mysqli_query($conn, $insertPerson);
                    $personal_id = mysqli_insert_id($conn);
                }

          
                $insertDonation = "INSERT INTO donation_detail 
                    (hospital_name, personal_id, blood_group, img, donated_at_hospital, donated_date, blood_type, cdate, status) 
                    VALUES 
                    ('".addslashes($hospital)."', '$personal_id', '".addslashes($bloodgroup)."', 
                    '".addslashes($imagename)."', '".addslashes($hospitaladdress)."', 
                    '".addslashes($donationdate)."', '".addslashes($bloodtype)."', '$cdate', 'Active')";
                mysqli_query($conn, $insertDonation);
            }
            $counter++;
        }

        fclose($handle);

        echo "<script>alert('Inserted Successfully');</script>";
        echo "<meta http-equiv='refresh' content='0;URL=../admin.php?action=donationdetail'>";
    } else {
        echo "<script>alert('File Upload Error! Please Try Again.');</script>";
    }
}
?>
