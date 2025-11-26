<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Add Permissions</h3>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div id="permissionForm">
                        <div class="x_title">
                            <h2>Permision Assignment (Over Roles)</h2>
                            <a href="admin.php?action=manage_permission" class="btn btn-danger" style="float:right;" title="Go To Permission List Page.">X</a>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="container">
                                <form id="permissionForm" class="form-group" action="post/addCreds.php" method="post">
                                    <div class="row">
                                        <div class="col-md-6 col-sm-12" style="text-align:center;">
                                            <!-- <label for="selRole">Select Role: </label> -->
                                            <select class="form-control select2" id="selRole" name="selRole" onchange="checkDB(this.id, this.value);" style="width:70%;" required>
                                                <option value="">Select Role</option>
                                                <?php
                                                $getRole = mysqli_query($conn, "SELECT * FROM tbl_role");
                                                while ($getRoles = mysqli_fetch_assoc($getRole)) {
                                                ?>
                                                    <option value="<?= $getRoles['id']; ?>"><?= $getRoles['role']; ?></option>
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
                                                    <option value="<?= $row['id']; ?>"><?= $row['page_name']; ?></option>
                                                <?php
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="container" style="text-align: center;">
                                        <button class="btn btn-lg btn-outline-success" type="submit" name="submitPermission" id="submitPermission">Submit</button>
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
    function checkDB(id, value) {
        $.ajax({
            type: "post",
            url: "ajax/checkRoles.php",
            data: {
                role_id: value
            },
            success: function(response) {
                if (response == '1') {
                    showAlert("info", "This Role is already having rights! You can update them.");
                    $("#" + id).val("");
                    $("#" + id).select2();
                }
            }
        });
    }

    $(document).ready(function() {
        // Initialize Select2
        $("#selPage").select2();

        // Handle changes in the select box
        $("#selPage").on("change", function() {
            // Check if "Select All" is selected
            if ($(this).val() && $(this).val().includes("all")) {
                // Select all options except the "Select All" option
                $(this).val($(this).find('option').not(':first').map(function() {
                    return this.value;
                })).trigger("change");
            }
        });
    });
</script>