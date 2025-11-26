<?php
if (isset($_GET['id'])) {
    $userId = $_GET['id'];
    $getUser = mysqli_query($conn, "SELECT * FROM tbl_login WHERE id='" . $userId . "'");
    if (mysqli_num_rows($getUser) > 0) {
        $user = mysqli_fetch_assoc($getUser);
?>
        <div class="right_col" role="main">
            <div class="">
                <div class="page-title">
                    <div class="title_left">
                        <h3>User Edit</h3>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">

                        <div class="x_panel">
                            <div class="x_title">
                                <h2>User Detail</h2>
                                <div class="clearfix"></div>
                            </div>
                            <div id="userForm">
                                <div class="x_content">
                                    <div class="container">
                                        <form id="userForm" class="form-group" action="post/addCreds.php" method="post" enctype="multipart/form-data">
                                           
                                            <div class="row" style="margin-top:20px;">
                                                <div class="col-md-4 col-sm-12">
                                                    <label for="name">Name: </label>
                                                    <input type="text" name="name" id="name" class="form-control" value="<?=$user['name'];?>">
                                                </div>
                                                <div class="col-md-4 col-sm-12">
                                                    <label for="email_id">Email Id: <font style="color:red;">*</font></label>
                                                    <input type="email" name="email_id" id="email_id" class="form-control" value="<?= $user['email_id']; ?>" required> 
                                                </div>
                                                <div class="col-md-4 col-sm-12">
                                                    <label for="mobile">Mobile No: <font style="color:red;">*</font></label>
                                                    <input type="tel" name="mobile" id="mobile" class="form-control" value="<?=$user['mobile_no'];?>" required>
                                                </div>
                                                
                                                <div class="col-md-4 col-sm-12">
                                                    <label for="paddress">Permanent Address: </label>
                                                    <input type="text" name="paddress" id="paddress" class="form-control" value="<?=$user['permanent_address'];?>" >
                                                </div>
                                                <div class="col-md-4 col-sm-12">
                                                    <label for="aadhar">Aadhar No.: </label>
                                                    <input type="text" name="aadhar" id="aadhar" class="form-control" value="<?=$user['aadhar'];?>">
                                                </div>
                                               
                                                <div class="col-md-4 col-sm-12">
                                                        <label for="role">Role: <font style="color:red;">*</font></label>
                                                        <select name="role" id="role" class="form-control select2" style="width:100%;" required>
                                                            <option value="">Select</option>
                                                            <?php
                                                                $query = mysqli_query($conn, "SELECT * FROM tbl_role where status='Active'  and role!='Admin' and role!='Customer'");
                                                                while($row = mysqli_fetch_assoc($query)){
                                                                    ?>
                                                                        <option value="<?=$row['id'];?>" <?php if($user['role_id']==$row['id']){echo "selected";} ?>><?=$row['role'];?></option>
                                                                    <?php
                                                                }
                                                            ?>
                                                        </select>
                                                </div>
                                                <div class="col-md-4 col-sm-12">
                                                    <label for="new_password">New Password: </label>
                                                    <input type="text" name="new_password" id="new_password" class="form-control" value="">
                                                </div>
                                                
                                            </div>
                                            <div class="container" style="text-align: center;margin-top:30px;">
                                                <button class="btn btn-lg btn-outline-success" type="submit" name="submitEditUser" id="submitEditUser" value="<?= $userId; ?>">Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script>
            function checkProductWithDB(value, productId) {
                if (value.trim() != "") {
                    $.ajax({
                        type: "post",
                        url: "ajax/checkProductNameDuplicasy.php",
                        data: {
                            productId: productId,
                            productName: value
                        },
                        success: function(response) {
                            if (response == '1') {
                                showAlert('warning', "Product Name Already Exist!");
                                $("#productName").val("");
                            }
                        }
                    });
                }
            }

            function typeSelect() {
                var type = $("#type").val();
                if (type.trim() != "") {
                    if (type == "raw") {
                        $("#rawRow").show();
                        $("#readyRow").hide();
                    } else if (type == "ready") {
                        $("#rawRow").hide();
                        $("#readyRow").show();
                    }
                } else {
                    $("#rawRow").hide();
                    $("#readyRow").hide();
                }
            }

        /*   function sameAddressAs(){
                var caddress = $("#caddress").val();
                var sameAddress1 = document.getElementById('sameAddress');
                if(sameAddress1.checked){
                    $("#paddress").val(caddress);
                }else{
                    $("#paddress").val("");
                }
            } */
        </script>
    <?php
    } else {
    ?>
        <script>
            Swal.fire({
                icon: 'warning', // 'success', 'error', 'warning', 'info', etc.
                title: 'There should be an Error! Please try again!',
                showConfirmButton: true, // Display the OK button
                allowOutsideClick: true, // Prevent closing by clicking outside the alert
                allowEscapeKey: true, // Prevent closing by pressing the Esc key
            }).then((result) => {
                if (result['isConfirmed']) {
                    history.back();
                }
            });
        </script>
<?php
    }
}
?>