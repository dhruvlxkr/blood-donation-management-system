<script>
    function setStatusUpdate1(a,b,c,d){
        if(d=='Active'){
                    Swal.fire({
                        icon: 'success', // 'success', 'error', 'warning', 'info', etc.
                        title: 'Do You want to activate the status?',
                        showCancelButton: true,
                        showConfirmButton: true, // Display the OK button
                        allowOutsideClick: true, // Prevent closing by clicking outside the alert
                        allowEscapeKey: true, // Prevent closing by pressing the Esc key
                    }).then((result) => {
                        if (result['isConfirmed']) {
                         setStatusUpdate(a,b,c,d);   
                        }
                        
                    });
            }
            else if (d=='Deactive'){
                Swal.fire({
                        icon: 'success', // 'success', 'error', 'warning', 'info', etc.
                        title: 'Do You want to deactivate the status?',
                        showCancelButton: true,
                        showConfirmButton: true, // Display the OK button
                        allowOutsideClick: true, // Prevent closing by clicking outside the alert
                        allowEscapeKey: true, // Prevent closing by pressing the Esc key
                    }).then((result) => {
                        if (result['isConfirmed']) {
                            setStatusUpdate(a,b,c,d);   
                        
                        }
                        
                    }); 
            }
        }
    
</script>
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h6>Role Management</h6>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div class="x_title">
                        <h2>Role List</h2>
                        <a href="admin.php?action=add_role" class="btn btn-info" id="roleAddButton" style="float:right;"title="Add Role">Add Role</a>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="table-responsive">
                            <table class="table display table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Role Name</th>
                                       <th>Current Status</th>
                                        <th>Action</th>
                                    </tr>
                                    <tr class="filters">
                                        <th>S.No.</th>
                                        <th>Role Name</th>
                                         <th>Current Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $counter = 1;
                                        $query = mysqli_query($conn, "SELECT * FROM tbl_role where status='Active'");
                                        while( $row = mysqli_fetch_array($query) ){
                                            ?>
                                                <tr>
                                                    <td><?=$counter;?></td>
                                                    <td><?=$row['role'];?></td>
                                                    <td><?=$row['status'];?></td>
                                                    <td>
                                                        <?php
                                                            if($row['id']!="1"){
                                                                ?>
                                                                    <button  class="btn btn-sm btn-outline-<?php if($row['status']=='Active'){echo "danger";}else{echo "success";} ?>" onclick="setStatusUpdate1('tbl_role', 'id', <?=$row['id'];?>,'<?php if($row['status']=='Active'){echo 'Deactive';}else{echo 'Active';} ?>')" ><i class="fa fa-industry" aria-hidden="true" title="<?php if($row['status']=='Active'){echo "Mark as Deactive";}else{echo "Mark as Active";} ?>"></i></button>
                                                                  <?php if($row['status']=='Active'){ ?>  <a class="btn btn-sm btn-outline-info" title="Edit Role" href="admin.php?action=edit_role&id=<?php echo $row['id']; ?>"><i class="fa fa-pencil"></i></a> <?php } ?>
                                                                <?php
                                                            }
                                                        ?>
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