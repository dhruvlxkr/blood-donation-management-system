
<style>
    .buttons-copy,.buttons-csv,.buttons-excel,.buttons-print,.buttons-pdf{
        display:none;
    }
</style>
<?php $doner = isset($_POST['doner']) ? $_POST['doner'] :'';
$from_date = isset($_POST['from_date']) ? $_POST['from_date'] :'';
$to_date = isset($_POST['to_date']) ? $_POST['to_date'] :'';
$hospital = isset($_POST['hospital']) ? $_POST['hospital'] :'';
$dated=''; $donorf='';$hospitalf='';
if($doner!=''){
    $donorf=" and personal_id='$doner'";
}
if($hospital!=''){
    $hospitalf=" and hospital_name ='$hospital'";
}
if($from_date!=''&&$to_date!=''){
$dated=" and donated_date between  '$from_date' and '$to_date'";
}
else if($from_date!=''){
    $dated=" and donated_date =  '$from_date'";
}
else if($to_date!=''){
    $dated=" and donated_date =  '$to_date'";
}?>
<div class="right_col" role="main">
   
    <div class="x_panel" id="importdivig" style="display:none;">
        <div class="float-right ">
            <button type="button" class="btn btn-danger" id="download_csv" name="download_csv" download>Download CSV Sample</button>
            <button type="button" class="btn btn-danger" id="closediv" name="closediv"><i class="fa fa-close"></i></button>
        </div>
        <div class="mt-5">
            <form id="add_form" class="center" action="post/donationdetailimport.php" method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-4">
                        <label class="col-form-label fw-bold">Import CSV</label>
                        <input type="file" name="detail_import" class="form-control" id="detail_import" accept=".csv">
                    </div>
                    <div class="col-md-4">
                        <label class="col-form-label fw-bold">Image ZIP</label>
                        <input type="file" name="image_zip" class="form-control" accept=".zip">
                    </div>
                    <div class="col-md-4">
                        <label class="col-form-label fw-bold">Date</label>
                        <input type="date" name="apply_date" class="form-control" id="apply_date">
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <button type="submit" name="add_detail" id="add_detail" class="btn btn-danger">Submit</button>
                </div>
            </form>
        </div>
    </div> 

    <div class="x_panel" id="filter_Div" style="display:none;">
        <div class="float-right ">
            <button type="button" class="btn btn-danger" id="filterclosediv" name="filterclosediv"><i class="fa fa-close"></i></button>
        </div>
        
            <form method="post" action="#">
                <div class="col-md-3">
                    <label>Select Donor:</label><br>
                    <select name="doner" id="doner" class="form-control select2" style="width:100%">
                        <option value="">Select Donor</option>
                        <?php 
                        
                        $personaldetail = mysqli_query($conn, "SELECT id,name,member_id FROM personal_detail where id in (SELECT DISTINCT personal_id FROM donation_detail WHERE status='Active')");
                        while ($row1 = mysqli_fetch_array($personaldetail)) { ?>
                        <option value="<?=$row1['id']?>" <?=$row1['id']==$doner?'selected':'';?>><?=$row1['name']?>(<?=$row1['member_id'];?>)</option>
                        <?php }  ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label>From Date:</label>
                    <input type="date" id="from_date" name="from_date"class="form-control" value="<?=$from_date;?>">
                </div>
                <div class="col-md-2">
                    <label>To Date:</label>
                    <input type="date" id="to_date" name="to_date"class="form-control" value="<?=$to_date;?>">
                </div>
                <div class="col-md-2">
                    <label>Hospital:</label><br>
                    <select id="hospital" name="hospital" class="form-control select2" style="width:100%">
                        <option value="">All Hospitals</option>
                        <?php
                        $hospitals = mysqli_query($conn, "SELECT DISTINCT hospital_name FROM donation_detail WHERE status='Active'");
                        while ($row = mysqli_fetch_assoc($hospitals)) {
                            ?><option value="<?=$row['hospital_name']?>" <?=$row['hospital_name']==$hospital?'selected':'';?>><?=$row['hospital_name'];?></option>
                        <?php }
                        ?>
                    </select>
                </div><br><br><br><br><br>
          
                
                <div style="text-align: center;">
                    <button id="filterBtn" class="btn btn-danger" type="submit">Filter</button>
                </div>
                
            </form>
      
       
    </div> 
    <div class="x_panel">
    <div class="title_left">
    <a href="post/donationdetailexportcsv.php?doner=<?=$doner;?>&from_date=<?=$from_date;?>&to_date=<?=$to_date;?>&hospital=<?=$hospital;?>" class="btn btn-danger float-right">Export CSV</a>
    <button type="button" class="btn btn-danger float-right" id="importdiv">Import</button> 
    <button type="button" class="btn btn-danger float-right" id="filterdiv">Filters</button> 
   
    
            <h3 style="color:#c82333;">Donation Detail</h3>
           
        </div>
   
    
    
        <div class="x_content table-responsive">
            <table  class="table table-bordered datatable-buttons" >
                <thead>
                    <tr>
                       
                        <th>Image</th>
                        <th>Donor</th>
                       
                       
                        
                    </tr>
                </thead>
                <tbody id="report_data">
                    <?php
                    $counter=1; 
                    $query = mysqli_query($conn,"SELECT * FROM donation_detail WHERE status = 'Active' $donorf $hospitalf $dated");
                    while($row = mysqli_fetch_array($query,MYSQLI_ASSOC)){ 
                    ?>
                <tr>
                   
                    <td><img src="img/<?=$row['img']!=''?$row['img']:'Sample_Donation.jpg'; ?>" width="70px" height="50px" alt="Doner Pic"><br><b>Type: </b><?php echo $row['blood_type']; ?><br><b>Place: </b><?php echo $row['hospital_name']; ?><br>
                     <b>Date: </b><?= ($row['donated_date']!=''?date('d-m-Y',strtotime($row['donated_date'])):''); ?>
                    </td>
                    <?php 
                     $donor = mysqli_query($conn,'SELECT * FROM personal_detail where status="Active" and id="'.$row['personal_id'].'"');
                     $donorrow = mysqli_fetch_array($donor,MYSQLI_ASSOC);
                     ?>
                     <td><b>Donor: </b><?php echo $donorrow['name']; ?><br>
                     <b>Member Id: </b><?php echo $donorrow['member_id']; ?><br>
                     <b>Mobile No: </b><?php echo $donorrow['mobile_no']; ?><br>
                     <b>Blood Group: </b><?php echo $row['blood_group']; ?><br><button class="btn btn-danger btn-sm" type="button" id="status_job" name="status_job" onclick="checkstatus(<?=$row['id'];?>,'donation_detail');">Delete</button></td>
                    
                     
                </tr>
                   <?php }?>
                </tbody>
                
            </table>

        </div>
    </div>
</div>

<script>
   $(document).ready(function () {

    $("#importdiv").on("click", function () {
        $("#importdivig").show();
    });

    $("#closediv").on("click", function () {
        $("#importdivig").hide();
    });

    
    $("#filterdiv").on("click", function () {
        $("#filter_Div").show();
    });

    $("#filterclosediv").on("click", function () {
        $("#filter_Div").hide();
    });


    document.getElementById("download_csv").addEventListener("click", function () {
        let csvContent = "Donor Name, Mobile No., Blood Group, Hospital, Hospital Address, Donation Date,Image,Blood Type\n";
        let blob = new Blob([csvContent], { type: "text/csv" });
        let url = window.URL.createObjectURL(blob);
        let a = document.createElement("a");
        a.href = url;
        a.download = "Donation Detail.csv";
        a.click();
        window.URL.revokeObjectURL(url);
    });
});

    function checkstatus(a,b){
         $.post("ajax/getcheckstatus.php", {id:a,table_name:b}, function(data){ 
     
            if (data>0){
                confirm('Are you sure you want to delete this?');  
            }else{
                alert('Not Delete.');  
            }
         });
         window.location.assign('admin.php?action=donationdetail');
}
  
</script>