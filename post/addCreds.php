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
                $cdate=date('Y-m-d H:i:s');
                for ($i = 1; $i <= $tono; $i++) {
                     
                    if(isset($_POST['name' . $i])!=''){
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
                       
                        
                        $m_insert = mysqli_query($conn, "INSERT INTO tbl_login (name, email_id, mobile_no, role_id, password, created_by, status, permanent_address, aadhar,cdate) VALUES('" . addslashes($name) . "','" . addslashes($email) . "','" . addslashes($mobile) . "','" . addslashes($role) . "','" . addslashes($password) . "','" . addslashes($_SESSION['login_id']) . "','Active' '".addslashes($paddress)."', '".addslashes($aadhar)."','$cdate')");
                    }}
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
                    $paddress = $_POST['paddress'];
                    $aadhar = $_POST['aadhar'];
                   
                    $pass = $_POST['new_password'];
                   
                    $password = md5($pass);
                   if ($name != "" && $email != ""&& $pass != "" && $role != "") {
                       
                        if($pass!=""){
                            
                            $m_insert = mysqli_query($conn, "UPDATE tbl_login SET name='".addslashes($name)."', email_id='".addslashes($email)."', mobile_no='".addslashes($mobile)."', role_id='".addslashes($role)."', password='".addslashes($password)."', updated_by='".$_SESSION['login_id']."', updated_date='".date('Y-m-d H:i:s')."', permanent_address='".addslashes($paddress)."', aadhar='".addslashes($aadhar)."' WHERE id='".$userId."'");
                        }else{
                          
                            $m_insert = mysqli_query($conn, "UPDATE tbl_login SET name='".addslashes($name)."', email_id='".addslashes($email)."', mobile_no='".addslashes($mobile)."', role_id='".addslashes($role)."', updated_by='".$_SESSION['login_id']."', updated_date='".date('Y-m-d H:i:s')."',permanent_address='".addslashes($paddress)."', aadhar='".addslashes($aadhar)."' WHERE id='".$userId."'");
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





            if (isset($_POST['submitConsigneer'])) {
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
                $sql = "INSERT INTO tbl_consigneer(consignee_company, consignee_company_name, state_name, address, state_code, contact_no, gstin, bank_name, holder_name, ifsc_code, account_no, created_by,status) VALUES('".addslashes($name)."', '".addslashes($comname)."','".addslashes($state_name)."','".addslashes($address)."','".addslashes($state_code)."','".addslashes($contact_no)."','".addslashes($gstin)."','".addslashes($bank_name)."','".addslashes($holder_name)."','".addslashes($ifsc_code)."','".addslashes($account_no)."','".addslashes($_SESSION['login_id'])."','Active')";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_consigneer&successMessage=Consignee Inserted Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=add_consigneer&errorMessage=Consignee Not Inserted. Try Again Later">
    <?php
                }
            }



            if (isset($_POST['submitEditConsigneer'])) {
                // Get form data
                $consigneeId = $_POST['submitEditConsigneer'];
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
                $sql = "UPDATE tbl_consigneer SET consignee_company='".addslashes($name)."', consignee_company_name='".addslashes($comname)."', state_name='".addslashes($state_name)."', address='".addslashes($address)."', state_code='".addslashes($state_code)."', contact_no='".addslashes($contact_no)."', gstin='".addslashes($gstin)."', bank_name='".addslashes($gstin)."', holder_name='".addslashes($holder_name)."', ifsc_code='".addslashes($ifsc_code)."', account_no='".addslashes($account_no)."', updated_by='".addslashes($_SESSION['login_id'])."', updated_date='".date('Y-m-d H:i:s')."' WHERE id='".addslashes($consigneeId)."'";
                if (mysqli_query($conn, $sql)) {
    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=manage_consigneer&successMessage=Consignee Updated Successfully">
        <?php
                } else {
                    ?>
        <meta http-equiv="refresh" content="0;URL=../admin.php?action=edit_consigneer&errorMessage=Consignee Not Updated. Try Again Later">
    <?php
                }
            }