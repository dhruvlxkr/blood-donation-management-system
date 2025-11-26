<style>
    /* Styles for the modal container */
    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%!important;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 1;
        overflow: auto;
    }

    /* Styles for the modal content */
    .modal-content {
        background-color: #fefefe;
        margin: 2% auto;
        padding: 20px;
        border: 1px solid #888;
        border-radius: 5px;
        width: 80%;
        max-width: 600px;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
        /* overflow: auto; */
    }

    /* Styles for the close button */
    .close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 24px;
        font-weight: bold;
        color: #888;
        cursor: pointer;
    }

    .close:hover {
        color: #555;
    }
</style>

<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
           
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">

                    <div class="x_title">
                        <h2>Users List</h2>
                        <a href="admin.php?action=add_user" class="btn btn-info" id="userAddButton" style="float:right;" title="Add Employee">Add Users</a>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="table-responsive">
                            <table class="table display table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Name</th>
                                        <th>Email ID</th>
                                        <th>Mobile No</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                    <tr class="filters">
                                        <th>S.No.</th>
                                        <th>Name</th>
                                        <th>Email ID</th>
                                        <th>Mobile No</th>
                                        <th>Role</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $counter = 1;
                                        $query = mysqli_query($conn, "SELECT l.id as id, r.id as role_id, l.name as name, l.email_id as email_id, r.role as role, l.mobile_no as mobile_no, l.status as status FROM tbl_login l JOIN tbl_role r ON l.role_id=r.id where l.type_user!='Customer'");
                                        while( $row = mysqli_fetch_array($query) ){
                                           
                                            
                                            ?>
                                                <tr>
                                                    <td><?=$counter;?></td>
                                                    <td><?=$row['name']!=""?$row['name']:"Not Available";?></td>
                                                    <td><?=$row['email_id'];?></td>
                                                    <td><?=$row['mobile_no']!=""?$row['mobile_no']:"Not Available";?></td>
                                                    <td><?=$row['role'];?></td>
                                                    <td>
                                                        <?php if($row['role']!='Admin'){?>
                                                        <button  class="btn btn-sm btn-outline-<?php if($row['status']=='Active'){echo "danger";}else{echo "success";} ?>" onclick="setStatusUpdate('tbl_login', 'id', <?=$row['id'];?>,'<?php if($row['status']=='Active'){echo 'Deactive';}else{echo 'Active';} ?>')" title="<?php if($row['status']=='Active'){echo "Mark as Deactive";}else{echo "Mark as Active";} ?>"><i class="fa fa-user" aria-hidden="true"></i></button>
                                                        <a class="btn btn-sm btn-outline-info" title="Edit User" href="admin.php?action=edit_user&id=<?php echo $row['id']; ?>"><i class="fa fa-pencil"></i></a>
                                                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="openDetailModal(<?=$row['id'];?>);"><i class="fa fa-eye" aria-hidden="true"></i></button>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php
                                            $counter++;
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Employee Detail</h2>
        <hr>
        <div class="container" id="modalContent">

        </div>
    </div>
</div>

<script>
    var modal = document.getElementById("myModal");
    var closeBtn = document.getElementsByClassName("close")[0];

    closeBtn.onclick = function() {
        modal.style.display = "none";
    }

    // Close the modal when the user clicks outside of it
    window.onclick = function(event) {

        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    function openDetailModal(userId) {
        $.ajax({
            type: "post",
            url: "ajax/getUserDetail.php",
            data: {
                userId: userId
            },
            success: function(response) {
                if (response.trim() != "") {
                    $('#modalContent').html(response);
                }
            }
        });
        modal.style.display = "block";
    }
</script>