<style>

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

    .buttons-print,.buttons-pdf,.buttons-csv{
        background-color:lightcoral;
        color:whitesmoke;
        margin: 1px;
    }
</style>
<div class="right_col" role="main">
    <div class="page-title">
        <div class="title_left">
            <h3>Blood Donation Outstanding Report</h3>
        </div>
    </div>
            
    <div class="x_panel">
        <div class="x_content table-responsive">

        <div class="row mb-3">
    <div class="col-md-3">
        <label>Select Donor:</label>
        <select name="doner" id="doner" class="form-control select2">
            <option value="">Select Donor</option>
            <?php
            $personaldetail = mysqli_query($conn, "SELECT * FROM personal_detail WHERE status='Active'");
            while ($row1 = mysqli_fetch_array($personaldetail)) {
                echo '<option value="'.$row1['id'].'">'.$row1['name'].'</option>';
            }
            ?>
        </select>
    </div>

    <div class="col-md-3">
        <label>From Date:</label>
        <input type="date" id="from_date" class="form-control">
    </div>

    <div class="col-md-3">
        <label>To Date:</label>
        <input type="date" id="to_date" class="form-control">
    </div>

    <div class="col-md-3">
        <label>Hospital:</label>
        <select id="hospital" class="form-control select2">
            <option value="">All Hospitals</option>
            <?php
            $hospitals = mysqli_query($conn, "SELECT DISTINCT donated_at_hospital FROM donation_detail WHERE status='Active'");
            while ($row = mysqli_fetch_assoc($hospitals)) {
                echo '<option value="'.$row['donated_at_hospital'].'">'.$row['donated_at_hospital'].'</option>';
            }
            ?>
        </select>
    </div>
</div>

<div class="mb-3" style="float:right">
    <button id="filterBtn" class="btn btn-primary">Filter</button>
</div>
<table id="productTable" class="table table-bordered">
    <thead>
        <tr style="background-color:#0380c2; color:white;">
            <th>Sr. No</th>
            <th>Hospital Name</th>
            <th>Donor Name</th>
            <th>Mobile No.</th>
            <th>Blood Group</th>
            <th>Donated At Hospital</th>
            <th>Donated Date</th>
            <th>Image</th>
        </tr>
    </thead>
    <tbody id="report_data">
        
    </tbody>
</table>

        </div>
    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
   $(document).ready(function () {
    let table = $('#productTable').DataTable({
        dom: 'Bfrtip',
        buttons: ['csv', 'pdf', 'print']
    });

    // Clear table by default
    table.clear().draw();

    function load_data() {
        let donor = $('#doner').val();
        let from = $('#from_date').val();
        let to = $('#to_date').val();
        let hospital = $('#hospital').val();

        // If all filters are default, clear the table
        if (!donor && !from && !to && !hospital) {
            $('#report_data').html('');
            table.clear().draw();
            return;
        }

        $.ajax({
            url: "ajax/fetch_filtered_report.php",
            method: "POST",
            data: { donor, from, to, hospital },
            success: function (data) {
                table.clear().destroy();
                $('#report_data').html(data);
                table = $('#productTable').DataTable({
                    dom: 'Bfrtip',
                    buttons: ['csv', 'pdf', 'print']
                });
            }
        });
    }

    $('#filterBtn').on('click', function () {
        load_data();
    });

    $('#resetBtn').on('click', function () {
        $('#doner').val('');
        $('#from_date').val('');
        $('#to_date').val('');
        $('#hospital').val('');
        $('#report_data').html('');
        table.clear().draw();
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
         window.location.assign('admin.php?action=donationdetail');
}

</script>