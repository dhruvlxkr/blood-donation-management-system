<?php
    if(isset($_GET['id']) && $_GET['id']!=""){
        $roleId = $_GET['id'];
        $getRole = mysqli_query($conn, "SELECT * FROM tbl_role WHERE id='".$roleId."'");
        $role = mysqli_fetch_assoc($getRole);
        ?>
        <div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Edit Role</h3>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                <div id="roleForm" style="">
                    <div class="x_title">
                        <h2>Role Detail</h2>
                        <a href="admin.php?action=manage_role" class="btn btn-outline-danger" style="float:right;" title="Go To Role Listing Page.">X</a>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="container">
                            <form id="categoryForm" class="form-group" action="post/addCreds.php" method="post">
                                <div class="row">
                                    <div class="col-md-6 col-sm-12">
                                        <label for="role_name">Role: <font style="color:red;">*</font></label>
                                        <input class="form-control" type="text" style="width:100%;" id="role_name" name="role_name" value="<?=$role['role'];?>" required>
                                    </div>
                                    <div class="col-md-6 col-sm-12"><br/>
                                         <button class="btn btn-outline-success" type="submit" name="submitEditRole" id="submitEditRole" value="<?=$roleId;?>">Update</button>
                                        </div>
                                </div>
                                
                            </form>
                        </div>
                    </div></div>
                </div>
            </div>
        </div>
    </div>
</div>
        <?php
    }else{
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
?>

