<?php 
$id = $_GET['id'];

$fetch = mysqli_query($conn,"SELECT * FROM personal_detail WHERE id = '$id' ");
$frow = mysqli_fetch_array($fetch,MYSQLI_ASSOC);

?>


<div class="right_col" role="main">
    <div class="page-title">
        <div class="title_left">
            <h3>Edit Detail</h3>
        </div>
    </div>

    <div class="x_panel">
        <div class="x_content table-responsive">
        <div class="container mt-5">
        <form id="editProductForm" method="POST" action="post/edit_detail.php" enctype="multipart/form-data">
         
            <input type="text" id="product_id" name="product_id" value="<?php echo $id ?>" style="display:none">

            <div class="form-group">
                <label>Name</label>
                <input type="text" class="form-control" name="name" id="name" value="<?php echo $frow['name']; ?>">
            </div>
            <div class="form-group">
                <label>Mobile No.</label>
                <input type="text" class="form-control" name="mobileno" id="mobileno" value="<?php echo $frow['mobile_no']; ?>">
            </div>
            <div class="form-group">
                <label>Address </label>
                <input type="text" class="form-control" name="address" id="address" value="<?php echo $frow['address']; ?>">
            </div>
            <div class="form-group">
                <label>Member id</label>
                <input type="text" class="form-control" name="memberid" id="memberid" value="<?php echo $frow['member_id']; ?>">
            </div>
            <div class="form-group">
                <label>Aadhar Card No.</label>
                <input type="text" class="form-control" name="aadhar" id="aadhar" value="<?php echo $frow['aadharno']; ?>">
            </div>
            <div class="form-group">
                <label>Date Of Birth.</label>
                <input type="text" class="form-control" name="dob" id="dob" value="<?php echo $frow['dob']; ?>">
            </div>
            <div class="form-group">
                <label>Image</label>
                <input type="file" class="form-control" name="image" id="image" >
            </div>
            <div class="form-group">
                <label>Blood Group</label>
                <input type="text" class="form-control" name="bloodgroup" id="bloodgroup" value="<?php echo $frow['bloodgroup']; ?>">
            </div>

         
            <button type="submit" class="btn btn-primary" name="edit_sbt_form" value="<?php echo $id ?>" id="edit_sbt_form">Update</button>
        </form>
    </div>
</div>

        </div>
    </div>
</div>
