<?php
include('../db_power.php');


if (isset($_POST['btn_login'])) {
    $input = $_POST['sign_input'];
    $password = isset($_POST['admin_pass']) ? md5($_POST['admin_pass']) : '';
    $userpassword = $_POST['user_pass'];
    


    
    if (filter_var($input, FILTER_VALIDATE_EMAIL)) {
        $login = "SELECT * FROM tbl_login WHERE email_id = '$input' AND password = '$password' AND status = 'Active'";
        $ppResc1 = mysqli_query($conn, $login);

        if (mysqli_num_rows($ppResc1) == 1) {
            $lor = mysqli_fetch_array($ppResc1, MYSQLI_ASSOC);
            $_SESSION['login_id'] = $lor['id'];
            $_SESSION['user_type'] = $lor['role_id'];
            $_SESSION['type'] = $lor['type_user'];
            mysqli_query($conn, "UPDATE tbl_login SET userlogin='0' WHERE id='" . $lor['id'] . "'");

             echo '<meta http-equiv="refresh" content="0;URL=../admin.php?msg=Login Successfully">';
            exit;
        } else {
             echo '<meta http-equiv="refresh" content="0;URL=../index.php?msg=Invalid Admin Credentials">';
            exit;
        }

    } else {
       $userQuery = "SELECT * FROM personal_detail WHERE mobile_no = '$input' AND member_id = '$userpassword' AND status='Active'";
        $userResult = mysqli_query($conn, $userQuery);

        if (mysqli_num_rows($userResult) == 1) {
            $user = mysqli_fetch_array($userResult, MYSQLI_ASSOC);
            $_SESSION['user_id'] = $user['id'];

            echo '<meta http-equiv="refresh" content="0;URL=../production/user_dashboard.php?msg=Login Successfully">';
            exit;
        } else {
             echo '<meta http-equiv="refresh" content="0;URL=../index.php?msg=Invalid Mobile Number">';
            exit;
        }
    }
}
?>
