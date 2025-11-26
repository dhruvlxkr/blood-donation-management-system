<?php
if (isset($_GET['id'])) {
    $permissionId = $_GET['id'];
    $getPermssion = mysqli_query($conn, "SELECT * FROM tbl_permission WHERE id='" . $permissionId . "'");
    if (mysqli_num_rows($getPermssion) > 0) {
        $perms = mysqli_fetch_assoc($getPermssion);
        $pages = explode(",", $perms["page_ids"]);
?>
        <div class="right_col" role="main">
            <div class="">
                <div class="page-title">
                    <div class="title_left">
                        <h3>Permission Edit</h3>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="row">
                    <div class="col-md-12 col-sm-12">

                        <div class="x_panel">
                            <div id="permissionForm">
                                <div class="x_content">
                                    <div class="container">
                                        <form id="permissionForm" class="form-group" action="post/addCreds.php" method="post">
                                            <div class="row">
                                                <div class="col-md-6 col-sm-12" style="text-align:center;">
                                                    <!-- <label for="selRole">Select Role: </label> -->
                                                    <select class="form-control select2" id="selRole" name="selRole" onchange="checkDB(this.id, this.value);" style="width:70%;" disabled required>
                                                        <option value="">Select Role</option>
                                                        <?php
                                                        $getRole = mysqli_query($conn, "SELECT * FROM tbl_role");
                                                        while ($getRoles = mysqli_fetch_assoc($getRole)) {
                                                        ?>
                                                            <option value="<?= $getRoles['id']; ?>" <?php if ($getRoles['id'] == $perms['role_id']) {
                                                                                                        echo "selected";
                                                                                                    } ?>><?= $getRoles['role']; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 col-sm-12" style="text-align:center;">
                                                    <select class="form-control select2" id="selPage" name="selPage[]" style="width:70%;" multiple="multiple">
                                                        <option value="all">Select All</option>
                                                        <?php
                                                        $getPage = mysqli_query($conn, "SELECT * FROM tbl_pages");
                                                        while ($row = mysqli_fetch_assoc($getPage)) {
                                                        ?>
                                                            <option value="<?= $row['id']; ?>" <?php if (in_array($row['id'], $pages)) {
                                                                                                    echo "selected";
                                                                                                } ?>><?= $row['page_name']; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="container" style="text-align: center;">
                                                <button class="btn btn-lg btn-outline-success" type="submit" name="submitEditPermission" id="submitEditPermission" value="<?= $permissionId; ?>">Update</button>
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
            $(document).ready(function() {
                // Initialize Select2
                $("#selPage").select2();

                // Handle changes in the select box
                $("#selPage").on("change", function() {
                    // Check if "Select All" is selected
                    if ($(this).val() && $(this).val().includes("all")) {
                        // Select all options except the "Select All" option
                        var allOptions = $(this).find('option').not(':first').map(function() {
                            return this.value;
                        }).get();

                        $(this).val(allOptions).trigger("change");
                    }
                });
            });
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