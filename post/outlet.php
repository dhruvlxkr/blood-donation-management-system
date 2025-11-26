<?php
// Check if the form was submitted
include("../db_power.php");
include("../generate_barcode.php");

if (isset($_POST['submitRole'])) {
    // Get form data
    $name = $_POST["nameRole"];
    // SQL query to insert the product into tbl_product
    $sql = "INSERT INTO tbl_role (role, created_by,status) VALUES ('" . addslashes($name) . "','" . $_SESSION['login_id'] . "','Active')";
    if (mysqli_query($conn, $sql)) {
?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_role&successMessage=Role Inserted Successfully"><?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_role&errorMessage=Role Not Inserted. Try Again Later">
    <?php
                }
            }
if (isset($_POST['submitpacking'])) {
    // Get form data
    $name = $_POST["nameRole"];
    $date=date('Y-m-d H:i:s');
    // SQL query to insert the product into tbl_product
    $sql = "INSERT INTO tbl_packing (packing, created_by,status,cdate) VALUES ('" . addslashes($name) . "','" . $_SESSION['login_id'] . "','Active','$date')";
    if (mysqli_query($conn, $sql)) {
?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_packing&successMessage=Packing Inserted Successfully"><?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_packing&errorMessage=Packing Not Inserted. Try Again Later">
    <?php
                }
            }


            if (isset($_POST['submitPermission'])) {
                // Get form data
                $role = $_POST["selRole"];
                $pages = $_POST["selPage"];
                $pagesPer = implode(",", $pages);
                // SQL query to insert the product into tbl_product
                $sql = "INSERT INTO tbl_permission (role_id, page_ids, created_by) VALUES ('" . addslashes($role) . "','" . addslashes($pagesPer) . "','" . $_SESSION['login_id'] . "')";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_permission&successMessage=Permission Inserted Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_permission&errorMessage=Permission Not Inserted. Try Again Later">
    <?php
                }
            }

            if (isset($_POST['submitEditPermission'])) {
                // Get form data
                $permissionId = $_POST['submitEditPermission'];
                $pages = $_POST["selPage"];
                $pagesPer = implode(",", $pages);
                // SQL query to insert the product into tbl_product
                $sql = "UPDATE tbl_permission SET page_ids='" . addslashes($pagesPer) . "', updated_by='" . $_SESSION['login_id'] . "', updated_date='" . date("Y-m-d H:m:i") . "' WHERE id='" . $permissionId . "'";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_permission&successMessage=Permission Updated Successfully"><?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_permission&errorMessage=Permission Not Updated. Try Again Later">
    <?php
                }
            }

            if (isset($_POST['submitUser'])) {
                $tono = $_POST['tono'];
                for ($i = 1; $i <= $tono; $i++) {
                    $name = $_POST['name' . $i];
                    $email = $_POST['email' . $i];
                    $mobile = $_POST['mobile' . $i];
                   // $caddress = $_POST['caddress' . $i];
                    $paddress = $_POST['paddress' . $i];
                    $aadhar = $_POST['aadhar' . $i];
                   // $license = $_POST['license' . $i];
                    $role = $_POST['role' . $i];
                    $pass = $_POST['pass' . $i];
                    $password = md5($pass);
                    $tran = "SHOW TABLE STATUS LIKE 'tbl_login'";
            $t1 = mysqli_query($conn, $tran);
            $trans_row = mysqli_fetch_array($t1, MYSQLI_ASSOC);
            $userId = $trans_row['Auto_increment'];
                    if ($name != "" && $email != "" && $role != "" && $pass != "") {
                        if (isset($_FILES['emp_image'.$i]['tmp_name'])) {
                            $imageTmpPath = $_FILES['emp_image'.$i]['tmp_name'];
                            $imageFileName = $_FILES['emp_image'.$i]['name'];
            
                            // Check if the uploaded file is an image
                            $imageFileType = strtolower(pathinfo($imageFileName, PATHINFO_EXTENSION));
                            if (in_array($imageFileType, ['jpeg', 'jpg', 'png', 'heic'])) {
                                // Generate a new unique filename for the image
                                $productImage = "emp_" . $userId . ".jpg"; // Use a unique name
        
                                // Set the path for the uploaded image and the WebP output
                                $imagePath = "../uploads/" . $productImage;
                                $webpPath = "../uploads/" . $productImage;
        
                                // Convert the uploaded image to WebP
                                if (compressImage($imageTmpPath, $webpPath)) {
                                    
                                } else {
                                    
                                }
                            } else {
                                
                            }
                        }
                        $m_insert = mysqli_query($conn, "INSERT INTO tbl_login (name, email_id, mobile_no, role_id, password, created_by, status, user, current_address, permanent_address, aadhar, license, emp_image) VALUES('" . addslashes($name) . "','" . addslashes($email) . "','" . addslashes($mobile) . "','" . addslashes($role) . "','" . addslashes($password) . "','" . addslashes($_SESSION['login_id']) . "','Active', null, '".addslashes($caddress)."', '".addslashes($paddress)."', '".addslashes($aadhar)."', '".addslashes($license)."', 'emp_" . $userId . ".jpg')");
                    }
                }
                if ($m_insert) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_users&successMessage=Users Added Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_users&errorMessage=Users Not Added. Try Again Later">
<?php
                }
            }





            if (isset($_POST['submitEditUser'])) {
                $userId = $_POST['submitEditUser'];
                    $name = $_POST['name'];
                    $email = $_POST['email_id'];
                    $mobile = $_POST['mobile'];
                    $role = $_POST['role'];
                    $caddress = $_POST['caddress'];
                    $paddress = $_POST['paddress'];
                    $aadhar = $_POST['aadhar'];
                    $license = $_POST['license'];
                    $pass = $_POST['new_password'];
                    $bank_name = $_POST['bank_name'];
                    $ifsc_code = $_POST['ifsc_code'];
                    $account_no = $_POST['account_no'];
                    $holder_name = $_POST['holder_name'];
                    $password = md5($pass);
                    if ($name != "" && $email != "" && $mobile != "" && $role != "") {
                        if (isset($_FILES['emp_image']['tmp_name'])) {
                            $imageTmpPath = $_FILES['emp_image']['tmp_name'];
                            $imageFileName = $_FILES['emp_image']['name'];
            
                            // Check if the uploaded file is an image
                            $imageFileType = strtolower(pathinfo($imageFileName, PATHINFO_EXTENSION));
                            if (in_array($imageFileType, ['jpeg', 'jpg', 'png', 'heic'])) {
                                // Generate a new unique filename for the image
                                $productImage = "emp_" . $userId . ".jpg"; // Use a unique name
            
                                // Set the path for the uploaded image and the WebP output
                                $imagePath = "../uploads/" . $productImage;
                                $webpPath = "../uploads/" . $productImage;
                                // Convert the uploaded image to WebP
                                if (compressImage($imageTmpPath, $webpPath)) {
                                    
                                } else {
                                    
                                }
                            } else {
                                
                            }
                        }
                        if($pass!=""){
                            $m_insert = mysqli_query($conn, "UPDATE tbl_login SET name='".addslashes($name)."', email_id='".addslashes($email)."', mobile_no='".addslashes($mobile)."', role_id='".addslashes($role)."', bank_name='".addslashes($bank_name)."', account_no='".addslashes($account_no)."', holder_name='".addslashes($holder_name)."', ifsc_code='".addslashes($ifsc_code)."', password='".addslashes($password)."', updated_by='".$_SESSION['login_id']."', updated_date='".date('Y-m-d H:i:s')."', emp_image='emp_".$userId.".jpg', current_address='".addslashes($caddress)."', permanent_address='".addslashes($paddress)."', aadhar='".addslashes($aadhar)."', license='".addslashes($license)."' WHERE id='".$userId."'");
                        }else{
                            $m_insert = mysqli_query($conn, "UPDATE tbl_login SET name='".addslashes($name)."', email_id='".addslashes($email)."', mobile_no='".addslashes($mobile)."', role_id='".addslashes($role)."', bank_name='".addslashes($bank_name)."', account_no='".addslashes($account_no)."', holder_name='".addslashes($holder_name)."', ifsc_code='".addslashes($ifsc_code)."', updated_by='".$_SESSION['login_id']."', updated_date='".date('Y-m-d H:i:s')."', emp_image='emp_".$userId.".jpg', current_address='".addslashes($caddress)."', permanent_address='".addslashes($paddress)."', aadhar='".addslashes($aadhar)."', license='".addslashes($license)."' WHERE id='".$userId."'");
                        }
                    }
                if ($m_insert) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_users&successMessage=Users Updated Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_users&errorMessage=Users Not Updated. Try Again Later">
<?php
                }
            }





            if (isset($_POST['submitEditRole'])) {
                // Get form data
                $roleId = $_POST['submitEditRole'];
                $role = $_POST["role_name"];
               // $status = $_POST["status"];
                // SQL query to insert the product into tbl_product
                $sql = "UPDATE tbl_role SET role='".addslashes($role)."', updated_by='".$_SESSION['login_id']."', updated_date='".date('Y-m-d H:i:s')."' WHERE id='".$roleId."'";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_role&successMessage=Role Updated Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_role&errorMessage=Role Not Updated. Try Again Later">
    <?php
                }
            }
if (isset($_POST['submitEditpacking'])) {
                // Get form data
                $roleId = $_POST['submitEditpacking'];
                $role = $_POST["role_name"];
               // $status = $_POST["status"];
                // SQL query to insert the product into tbl_product
                $sql = "UPDATE tbl_packing SET packing='".addslashes($role)."', updated_by='".$_SESSION['login_id']."', updated_date='".date('Y-m-d H:i:s')."' WHERE id='".$roleId."'";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_packing&successMessage=Packing Updated Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_packing&errorMessage=Packing Not Updated. Try Again Later">
    <?php
                }
            }





            if (isset($_POST['submitoutlet'])) {
                // Get form data
                $name = $_POST['name'];
                $comname = $_POST['comname'];
                $address = $_POST['address'];
                $contact_no = $_POST['contact_no'];
                $state_name = $_POST['state_name'];
                $gstin = $_POST['gstin'];
                $state_code = $_POST['state_code'];
                $bank_name = $_POST['bank_name'];
                $ifsc_code = $_POST['ifsc_code'];
                $account_no = $_POST['account_no'];
                $holder_name = $_POST['holder_name'];
                $dl_no=$_POST['dl_no'];
                $tran="SHOW TABLE STATUS LIKE 'tbl_outlet'";
$t1 =mysqli_query($conn,$tran);
  $trans_row = mysqli_fetch_array($t1,MYSQLI_ASSOC);
  $trans_id = $trans_row['Auto_increment'];     
  	$up_img='';
$up_name = $_FILES['pan_card']['name'];
   $upload_dir = "../uploads/pancard/";
   
 $uname=mt_rand(100000, 999999). basename($_FILES["pan_card"]["name"]);
     $upload_file = $upload_dir .$trans_id.$uname;
     
     $imageFileType1 = strtolower(pathinfo($upload_file,PATHINFO_EXTENSION));
  // Valid file extensions
  $extensions_arr1 = array("jpg","jpeg","png","gif");
	
   if(in_array($imageFileType1,$extensions_arr1))
 {
   if(move_uploaded_file($_FILES['pan_card']['tmp_name'],$upload_file)){
   $up_img=$trans_id.$uname;
   }  
   else{
       $up_img='';
   ?><script>alert("Pan Card Image not uploaded,Try Again Later");</script>
    <?php 
   }
  }
   else
   {
       $up_img='';
   ?>   <script>alert("Pan Card Image not uploaded,Try Again Later");</script>
   <?php 
 }      
$up_img1='';
$up_name1 = $_FILES['aadhar_card']['name'];
   $uplad_dir = "../uploads/aadharcard/";
   
 $uname1=mt_rand(100000, 999999). basename($_FILES["aadhar_card"]["name"]);
     $uplad_file = $uplad_dir .$trans_id.$uname1;
    
     $imageType1 = strtolower(pathinfo($uplad_file,PATHINFO_EXTENSION));
  // Valid file extensions
  $extensions_arr1 = array("jpg","jpeg","png","gif");
	
   if(in_array($imageType1,$extensions_arr1))
 {
   if(move_uploaded_file($_FILES['aadhar_card']['tmp_name'],$uplad_file)){
   $up_img1=$trans_id.$uname1;
   }  
   else{
       $up_img1='';
   ?><script>alert("Aadhar Card not uploaded,Try Again Later");</script>
    <?php 
   }
  }
   else
   {
       $up_img1='';
   ?>   <script>alert("Aadhar Card not uploaded,Try Again Later");</script>
   <?php 
 }   
 
                $sql = "INSERT INTO tbl_outlet(outlet_company,state_name, address, state_code, contact_no, gstin, bank_name, holder_name, ifsc_code, account_no, created_by,status,pan_card,aadhar_card,dl_no) VALUES('".addslashes($name)."','".addslashes($state_name)."','".addslashes($address)."','".addslashes($state_code)."','".addslashes($contact_no)."','".addslashes($gstin)."','".addslashes($bank_name)."','".addslashes($holder_name)."','".addslashes($ifsc_code)."','".addslashes($account_no)."','".addslashes($_SESSION['login_id'])."','Active','$up_img','$up_img1','$dl_no')";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_outlet&successMessage=Outlet Inserted Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=add_outlet&errorMessage=Outlet Not Inserted. Try Again Later">
    <?php
                }
            }



            if (isset($_POST['submitEditOutlet'])) {
                // Get form data
                $consigneeId = $_POST['submitEditOutlet'];
                $name = $_POST['name'];
               
                $address = $_POST['address'];
                $contact_no = $_POST['contact_no'];
                $state_name = $_POST['state_name'];
                $gstin = $_POST['gstin'];
                $state_code = $_POST['state_code'];
                $bank_name = $_POST['bank_name'];
                $ifsc_code = $_POST['ifsc_code'];
                $account_no = $_POST['account_no'];
                $holder_name = $_POST['holder_name'];
                 $dl_no=$_POST['dl_no'];
                echo $dl_no;
                	$up_img='';
$up_name = $_FILES['pan_card']['name'];
   $upload_dir = "../uploads/pancard/";
   
 $uname=mt_rand(100000, 999999). basename($_FILES["pan_card"]["name"]);
     $upload_file = $upload_dir .$trans_id.$uname;
     
     $imageFileType1 = strtolower(pathinfo($upload_file,PATHINFO_EXTENSION));
  // Valid file extensions
  $extensions_arr1 = array("jpg","jpeg","png","gif");
	
   if(in_array($imageFileType1,$extensions_arr1))
 {
   if(move_uploaded_file($_FILES['pan_card']['tmp_name'],$upload_file)){
   $up_img=$trans_id.$uname;
   }  
   else{
       $up_img='';
   ?><script>alert("Pan Card Image not uploaded,Try Again Later");</script>
    <?php 
   }
  }
   else
   {
       $up_img='';
   ?>   <script>alert("Pan Card Image not uploaded,Try Again Later");</script>
   <?php 
 }      
$up_img1='';
$up_name1 = $_FILES['aadhar_card']['name'];
   $uplad_dir = "../uploads/aadharcard/";
   
 $uname1=mt_rand(100000, 999999). basename($_FILES["aadhar_card"]["name"]);
     $uplad_file = $uplad_dir .$trans_id.$uname1;
    
     $imageType1 = strtolower(pathinfo($uplad_file,PATHINFO_EXTENSION));
  // Valid file extensions
  $extensions_arr1 = array("jpg","jpeg","png","gif");
	
   if(in_array($imageType1,$extensions_arr1))
 {
   if(move_uploaded_file($_FILES['aadhar_card']['tmp_name'],$uplad_file)){
   $up_img1=$trans_id.$uname1;
   }  
   else{
       $up_img1='';
   ?><script>alert("Aadhar Card not uploaded,Try Again Later");</script>
    <?php 
   }
  }
   else
   {
       $up_img1='';
   ?>   <script>alert("Aadhar Card not uploaded,Try Again Later");</script>
   <?php 
 }   
                $sql = "UPDATE tbl_outlet SET outlet_company='".addslashes($name)."', state_name='".addslashes($state_name)."', address='".addslashes($address)."', state_code='".addslashes($state_code)."', contact_no='".addslashes($contact_no)."', gstin='".addslashes($gstin)."', bank_name='".addslashes($gstin)."', holder_name='".addslashes($holder_name)."', ifsc_code='".addslashes($ifsc_code)."', account_no='".addslashes($account_no)."',dl_no='".$dl_no."',pan_card='".$up_img."',aadhar_card='".$up_img1."', updated_by='".addslashes($_SESSION['login_id'])."', updated_date='".date('Y-m-d H:i:s')."' WHERE id='".addslashes($consigneeId)."'";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_outlet&successMessage=Outlet Updated Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_outlet&errorMessage=Outlet Not Updated. Try Again Later">
    <?php
                }
            }