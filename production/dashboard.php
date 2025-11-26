<style>
.dt-buttons{display:none;}
h3 { color: black !important; }
    .zoom-trigger { transition: transform 0.3s; }
    .zoom-trigger:hover { transform: scale(2); }
     .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.7);
        z-index: 1;
    }
    .modal-content {
        background-color: #fefefe;
        margin: 10% auto;
        padding: 20px;
        border: 1px solid #888;
        border-radius: 5px;
        width: 80%;
        max-width: 800px;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
    }

   
    
    .close {
       
         position: absolute;
        top: 10px;
        right: 10px;
        font-size: 15px;
    font-weight: bold;
        color: white;
        background-color:#6ab187;
        cursor: pointer;
        padding:10px;
    }

    
    .close:hover {
        color: #555;
    }
    .nav-tabs > li.active > a {
    background-color: #337ab7;
    color: white;
}
</style>

<div class="right_col" role="main">
<div class="x_panel" id="importdivig" style="display:none;">
<div class="float-right ">
      <button type="button" class="btn btn-danger" id="download_csv" name="download_csv" download>Download Sample Csv</button>
      <button type="button" class="btn btn-danger" id="closediv" name="closediv"><i class="fa fa-close"></i></button>
      </div>
      <div class="mt-5">
      <form id="add_form" class="center" action="post/importproducts.php" method="POST" enctype="multipart/form-data">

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

    <div class="x_panel"> <div class="mb-3">
    <div class="title_left">
    <a href="post/personaldetailexportcsv.php" class="btn btn-danger float-right">Export CSV</a>
    <a href='admin.php?action=createuser' class="btn btn-danger float-right" id="createuser">Add Donor</a>
    <button type="button" class="btn btn-danger float-right" id="importdiv">Import</button>
            <h3 style="color:#c82333!important">Donor Detail</h3>
        </div>
    
</div>
       <div class="x_content table-responsive">
          
   
            <table id="productTable" class="table table-bordered datatable-buttons" >
                <thead>
                    <tr >
                        <th >Detail </th>
                        <th >Image</th>
                    </tr>
                </thead>
                
                <tbody>
                    <?php
                    $counter=1;
                    $query = mysqli_query($conn,"SELECT * FROM personal_detail WHERE status = 'Active'");
                    while($row = mysqli_fetch_array($query,MYSQLI_ASSOC)){ 
                    ?>
                <tr>
                   <td><b>Donor:-</b> <?php echo $row['name']; ?><br>
                     <b>Mobile No.:-</b> <?php echo $row['mobile_no']; ?><br>
                     <b>Address:-</b> <?php echo $row['address']; ?><br>
                     <b>Member Id:-</b> <?php echo $row['member_id']; ?><br>
                     <b>Aadhar No:-</b> <?php echo $row['aadharno']; ?><br>
                     <b>DOB:-</b> <?php echo isset($row['dob'])?$row['dob']:''; ?><br>
                     <b>Blood Group:-</b> <?php echo $row['bloodgroup']; ?>
                    </td>
                     <td><a class="example-image-link" href="<?='img/'.$row['image'];?>" data-lightbox="example-1" target="_blank">
<img class="example-image" src="<?=$row['image']!=''?'img/'.$row['image']:'Sample_User_Icon.png'; ?>" width='30'></a><br><br>
<button class="btn btn-danger btn-sm" type="button" id="status_job" name="status_job" onclick="checkstatus(<?=$row['id'];?>,'personal_detail');">Delete</button><a class="btn btn-danger btn-sm" href="admin.php?action=edit_personal&id=<?php echo $row['id'] ?>">Edit</a></td>
                    
                </tr>
                   <?php }?>
                </tbody>
                
            </table>    

        </div>
    </div>

  
</div>


<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    function exportTabToCSV(tableId) {
    let table = document.getElementById(tableId);
    let rows = Array.from(table.rows);
    let csv = [];

    rows.forEach(row => {
        let cols = Array.from(row.cells).map(cell => `"${cell.innerText.replace(/"/g, '""')}"`);
        csv.push(cols.join(","));
    });

    let csvContent = csv.join("\n");
    let blob = new Blob([csvContent], { type: "text/csv" });
    let url = window.URL.createObjectURL(blob);

    let a = document.createElement("a");
    a.href = url;
    a.download = tableId + ".csv";
    a.click();
    window.URL.revokeObjectURL(url);
}

function exportTabToPDF(tableId) {
    let element = document.getElementById(tableId);
    let opt = {
        margin: 0.5,
        filename: tableId + '.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'a3', orientation: 'landscape' }
    };
    html2pdf().from(element).set(opt).save();
}

function printTabTable(tableId) {
    let tableHTML = document.getElementById(tableId).outerHTML;
    let newWin = window.open("");
    newWin.document.write(`<html><head><title>Print</title>
        <style>table {border-collapse: collapse; width: 100%;} table, th, td {border: 1px solid black; padding: 5px;}</style>
    </head><body>${tableHTML}</body></html>`);
    newWin.print();
    newWin.close();
}
function exportToCSV() {
    let table = document.querySelector("#productTable");
    let rows = Array.from(table.rows);
    let csv = [];

    rows.forEach(row => {
        let cols = Array.from(row.cells).map(cell => `"${cell.innerText.replace(/"/g, '""')}"`);
        csv.push(cols.join(","));
    });

    let csvContent = csv.join("\n");
    let blob = new Blob([csvContent], { type: "text/csv" });
    let url = window.URL.createObjectURL(blob);

    let a = document.createElement("a");
    a.href = url;
    a.download = "personal_details.csv";
    a.click();
    window.URL.revokeObjectURL(url);
}

function exportToPDF() {
    let element = document.querySelector("#productTable");
    let opt = {
        margin:       0.5,
        filename:     'personal_details.pdf',
        image:        { type: 'jpeg', quality: 0.98 },
        html2canvas:  { scale: 2 },
        jsPDF:        { unit: 'in', format: 'a3', orientation: 'landscape' }
    };
    html2pdf().from(element).set(opt).save();
}

function printTable() {
    let divToPrint = document.querySelector("#productTable").outerHTML;
    let newWin = window.open("");
    newWin.document.write(`<html><head><title>Print</title>
        <style>table {border-collapse: collapse; width: 100%;} table, th, td {border: 1px solid black; padding: 5px;}</style>
    </head><body>${divToPrint}</body></html>`);
    newWin.print();
    newWin.close();
}
</script>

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
        let csvContent = "Name,Mobile No.,Address,Member ID,Aadhar Card No.,Image Name,Blood Group,Date of Birth\n";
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
              confirm('Are you sure you want to delete this?');  
            }else{
                alert('Not Delete');  
            }
         });
         window.location.assign('admin.php?action=dashboard');
}

</script>