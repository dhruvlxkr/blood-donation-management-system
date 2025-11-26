
<style>
    .nav-tabs > li > a {
        background-color: white;
        color: black;
      
    }

    .nav-tabs > li.active > a,
    .nav-tabs > li.active > a:focus,
    .nav-tabs > li.active > a:hover {
        background-color: #c82333 !important;
        color: white !important;
        border: 1px solid #ddd;
        border-radius:10px;
    }

    .nav-tabs > li > a:hover {
        background-color: #f2f2f2;
        border-radius:10px;
    }
</style>



<div class="right_col" role="main">
  
    <div class=" x_panel">
    <div class="title_left">
            <h3 style="color:#c82333;">Missing Information Report</h3>
        </div>
    
    <ul class="nav nav-tabs">
        <li class="active"><a data-toggle="tab"  href="#missing_mobile">Missing Mobile</a></li>
        <li><a data-toggle="tab" href="#missing_email">Missing Member Id</a></li>
        <li><a data-toggle="tab" href="#missing_address">Missing Address</a></li>
        <li><a data-toggle="tab" href="#missing_image">Missing Image</a></li>
        <li><a data-toggle="tab" href="#missing_dob">Missing Date Of Birth</a></li>
        <li><a data-toggle="tab" href="#missing_blood">Missing Blood Group</a></li>
    </ul>

    <div class="tab-content">
        <!-- Missing Mobile Tab -->
        <div id="missing_mobile" class="tab-pane fade in active">
        <div class="mt-3" style="float:right">
               
               <a href="post/personaldetailexportcsv.php?m_type=mobile" class="btn btn-danger">Export CSV</a>
               </div>
           

            <div class="table-responsive">
                <table class="table table-bordered display">
                    <thead>
                    <tr>
                            <th>Detail</th>
                            <th>Image</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 1;
                        $query = mysqli_query($conn, "SELECT * FROM personal_detail WHERE status = 'Active' AND (mobile_no IS NULL OR mobile_no = '')");
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td>
                               <b>Name:-</b> <?= $row['name']; ?><br>
                               <b>Mobile No.:-</b> <?= $row['mobile_no']; ?><br>
                               <b>Member Id:-</b> <?= $row['member_id']; ?><br>
                               <b>Address:-</b> <?= $row['address']; ?><br>
                               <b>Aadhar No:-</b> <?= $row['aadharno']; ?><br>
                               <b>Blood Group:-</b> <?= $row['bloodgroup']; ?>
                            </td>
                               
                                <td><img src="img/<?= $row['image']?>" width="100px" height="100px" alt="Not Image"><br><br>
                                    <a class="btn btn-danger btn-sm" href="admin.php?action=edit_personal&id=<?php echo $row['id'] ?>">Edit</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Missing Email Tab -->
        <div id="missing_email" class="tab-pane fade">
        <div class="mt-3" style="float:right">
               
               <a href="post/personaldetailexportcsv.php?m_type=member_id" class="btn btn-danger">Export CSV</a>
               </div>
          
            <div class="table-responsive">
                <table class="table table-bordered display">
                <thead>
                    <tr>
                            <th>Detail</th>
                            <th>Image</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 1;
                        $query = mysqli_query($conn, "SELECT * FROM personal_detail WHERE status = 'Active' AND (member_id IS NULL OR member_id = '')");
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                             <tr>
                                <td>
                               <b>Name:-</b> <?= $row['name']; ?><br>
                               <b>Mobile No.:-</b> <?= $row['mobile_no']; ?><br>
                               <b>Member Id:-</b> <?= $row['member_id']; ?><br>
                               <b>Address:-</b> <?= $row['address']; ?><br>
                               <b>Aadhar No:-</b> <?= $row['aadharno']; ?><br>
                               <b>Blood Group:-</b> <?= $row['bloodgroup']; ?>
                            </td>
                               
                                <td><img src="img/<?= $row['image']?>" width="100px" height="100px" alt="Not Image"><br><br>
                                    <a class="btn btn-danger btn-sm" href="admin.php?action=edit_personal&id=<?php echo $row['id'] ?>">Edit</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Missing Address Tab -->
        <div id="missing_address" class="tab-pane fade">
        <div class="mt-3" style="float:right">
               
               <a href="post/personaldetailexportcsv.php?m_type=address" class="btn btn-danger">Export CSV</a>
               </div>
           
            <div class="table-responsive">
                <table class="table table-bordered display">
                <thead>
                    <tr>
                            <th>Detail</th>
                            <th>Image</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 1;
                        $query = mysqli_query($conn, "SELECT * FROM personal_detail WHERE status = 'Active' AND (address IS NULL OR address = '')");
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                             <tr>
                                <td>
                               <b>Name:-</b> <?= $row['name']; ?><br>
                               <b>Mobile No.:-</b> <?= $row['mobile_no']; ?><br>
                               <b>Member Id:-</b> <?= $row['member_id']; ?><br>
                               <b>Address:-</b> <?= $row['address']; ?><br>
                               <b>Aadhar No:-</b> <?= $row['aadharno']; ?><br>
                               <b>Blood Group:-</b> <?= $row['bloodgroup']; ?>
                            </td>
                               
                                <td><img src="img/<?= $row['image']?>" width="100px" height="100px" alt="Not Image"><br><br>
                                    <a class="btn btn-danger btn-sm" href="admin.php?action=edit_personal&id=<?php echo $row['id'] ?>">Edit</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    
         <!-- Missing Image Tab -->
        <div id="missing_image" class="tab-pane fade">
            
        <div class="mt-3" style="float:right">
               
               <a href="post/personaldetailexportcsv.php?m_type=image" class="btn btn-danger">Export CSV</a>
               </div>
            <div class="table-responsive">
                <table class="table table-bordered display">
                <thead>
                    <tr>
                            <th>Detail</th>
                            <th>Image</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 1;
                        $query = mysqli_query($conn, "SELECT * FROM personal_detail WHERE status = 'Active' AND (image IS NULL OR image = '')");
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td>
                               <b>Name:-</b> <?= $row['name']; ?><br>
                               <b>Mobile No.:-</b> <?= $row['mobile_no']; ?><br>
                               <b>Member Id:-</b> <?= $row['member_id']; ?><br>
                               <b>Address:-</b> <?= $row['address']; ?><br>
                               <b>Aadhar No:-</b> <?= $row['aadharno']; ?><br>
                               <b>Blood Group:-</b> <?= $row['bloodgroup']; ?>
                            </td>
                               
                                <td><img src="img/<?= $row['image']?>" width="100px" height="100px" alt="Not Image"><br><br>
                                    <a class="btn btn-danger btn-sm" href="admin.php?action=edit_personal&id=<?php echo $row['id'] ?>">Edit</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>


         <!-- Missing dob Tab -->
         <div id="missing_dob" class="tab-pane fade">
         <div class="mt-3" style="float:right">
               
               <a href="post/personaldetailexportcsv.php?m_type=dob" class="btn btn-danger">Export CSV</a>
               </div>

            <div class="table-responsive">
                <table class="table table-bordered display">
                <thead>
                    <tr>
                            <th>Detail</th>
                            <th>Image</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 1;
                        $query = mysqli_query($conn, "SELECT * FROM personal_detail WHERE status = 'Active' AND (dob IS NULL OR dob = '')");
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                             <tr>
                                <td>
                               <b>Name:-</b> <?= $row['name']; ?><br>
                               <b>Mobile No.:-</b> <?= $row['mobile_no']; ?><br>
                               <b>Member Id:-</b> <?= $row['member_id']; ?><br>
                               <b>Address:-</b> <?= $row['address']; ?><br>
                               <b>Aadhar No:-</b> <?= $row['aadharno']; ?><br>
                               <b>Blood Group:-</b> <?= $row['bloodgroup']; ?>
                            </td>
                               
                                <td><img src="img/<?= $row['image']?>" width="100px" height="100px" alt="Not Image"><br><br>
                                    <a class="btn btn-danger btn-sm" href="admin.php?action=edit_personal&id=<?php echo $row['id'] ?>">Edit</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>


         <!-- Missing blood Tab -->
         <div id="missing_blood" class="tab-pane fade">
         <div class="mt-3" style="float:right">
               
               <a href="post/personaldetailexportcsv.php?m_type=bloodgroup" class="btn btn-danger">Export CSV</a>
               </div>
          
            <div class="table-responsive">
                <table class="table table-bordered display">
                <thead>
                    <tr>
                            <th>Detail</th>
                            <th>Image</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $counter = 1;
                        $query = mysqli_query($conn, "SELECT * FROM personal_detail WHERE status = 'Active' AND (bloodgroup IS NULL OR bloodgroup = '')");
                        while ($row = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td>
                               <b>Name:-</b> <?= $row['name']; ?><br>
                               <b>Mobile No.:-</b> <?= $row['mobile_no']; ?><br>
                               <b>Member Id:-</b> <?= $row['member_id']; ?><br>
                               <b>Address:-</b> <?= $row['address']; ?><br>
                               <b>Aadhar No:-</b> <?= $row['aadharno']; ?><br>
                               <b>Blood Group:-</b> <?= $row['bloodgroup']; ?>
                            </td>
                               
                                <td><img src="img/<?= $row['image']?>" width="100px" height="100px" alt="Not Image"><br><br>
                                    <a class="btn btn-danger btn-sm" href="admin.php?action=edit_personal&id=<?php echo $row['id'] ?>">Edit</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>


<script>
    $(document).ready(function(){
    $('.nav-tabs a').click(function(){
        $(this).tab('show');
    });

    $('.nav-tabs a:first').tab('show');
});
$(document).ready(function () {
    
    $('.nav-tabs li:first').addClass('active');
    $('.tab-content .tab-pane:first').addClass('in active');

   
    $('.nav-tabs a').on('click', function (e) {
        e.preventDefault();

        
        $('.nav-tabs li').removeClass('active');
       
        $(this).parent().addClass('active');

        
        $('.tab-content .tab-pane').removeClass('in active');
      
        $($(this).attr('href')).addClass('in active');
    });


    $("#importdiv").on("click", function () {
        $("#importdivig").show();
    });

    $("#closediv").on("click", function () {
        $("#importdivig").hide();
    });


    document.getElementById("download_csv").addEventListener("click", function () {
        let csvContent = "Name,Mobile No.,Address,Member ID,Aadhar Card No.,Image Name,Blood Group\n";
        let blob = new Blob([csvContent], { type: "text/csv" });
        let url = window.URL.createObjectURL(blob);
        let a = document.createElement("a");
        a.href = url;
        a.download = "personaldetail.csv";
        a.click();
        window.URL.revokeObjectURL(url);
    });
});
    function checkstatus(a,b){
         $.post("ajax/getcheckstatus.php", {id:a,table_name:b}, function(data){ 
     
            if (data>0){
              alert('Status Update Successfully.');  
            }else{
                alert('Status Not Update Successfully.');  
            }
         });
         window.location.assign('admin.php?action=dashboard');
}
$(document).ready(function () {
    
    $('.nav-tabs li:first').addClass('active');
    $('.tab-content .tab-pane:first').addClass('in active');

   
    $('.nav-tabs a').on('click', function (e) {
        e.preventDefault();

        
        $('.nav-tabs li').removeClass('active');
       
        $(this).parent().addClass('active');

        
        $('.tab-content .tab-pane').removeClass('in active');
      
        $($(this).attr('href')).addClass('in active');
    });


    $("#importdiv").on("click", function () {
        $("#importdivig").show();
    });

    $("#closediv").on("click", function () {
        $("#importdivig").hide();
    });


    document.getElementById("download_csv").addEventListener("click", function () {
        let csvContent = "Name,Mobile No.,Address,Email Id,Aadhar Card No.,Pancard No.,Image Name,Blood Group\n";
        let blob = new Blob([csvContent], { type: "text/csv" });
        let url = window.URL.createObjectURL(blob);
        let a = document.createElement("a");
        a.href = url;
        a.download = "personaldetail.csv";
        a.click();
        window.URL.revokeObjectURL(url);
    });
});

</script>