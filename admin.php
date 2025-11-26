<?php
include('db_power.php');
//  session_start();
//if(!isset($_SESSION['login_id']) ) {
  if (isset($_SESSION['login_id']) && isset($_SESSION['user_type'])) {
    if (isset($_GET['action'])) {
      $action = $_GET['action'];
    } else {
      $action = 'dashboard';
    }
  } else {
    header("Location: index.php");
  } 
  
$getdat = mysqli_query($conn, "SELECT * from tbl_login where status='Active' AND id='".$_SESSION['login_id']."'");
$getdat1 = mysqli_fetch_array($getdat, MYSQLI_ASSOC);
if ($getdat1['userlogin'] != '0') {
  //session is set
?>
  <meta http-equiv="refresh" content="0;URL=index.php"><?php
                                                      } else { ?>
  <!DOCTYPE html>
  <html lang="en">
  <?php include("production/head.php");
  ?>
  
                                                        
  <style>
    .table{
      box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);
      border-radius: 5px;
    }
    div.dataTables_wrapper {
    padding-left: 0;
    padding-right: 0;
}

 .right_col{
     color:black;
 }   

.btn-group{
  margin-top: 5px;
    margin-left: 10px;padding: 1px 5px;
}.btn{padding: 1px 5px;
}
.modal{
  overflow: auto!important;
}
label{
  margin-top:10px;
  margin-bottom:0px;
}

/* Mobile Styles */
@media (max-width: 768px) {
  button#forMobile{
            display:block;
        }
        label#forDeskTop{
          display:none;
        }
        label#forMobile{
          display:block;
        }
    }

    @media print{
      button#forMobile{
        display:none;
      }
    }
    @media (max-width: 768px) {
    .page-title .title_left {
    text-align: center;
    float: none;
        width:100%;
    }}
  </style>
  <script>

function showAlert(type, message) {
    Swal.fire({
        icon: type, // 'success', 'error', 'warning', 'info', etc.
        title: message,
        showConfirmButton: true, // Display the OK button
        allowOutsideClick: true, // Prevent closing by clicking outside the alert
        allowEscapeKey: true, // Prevent closing by pressing the Esc key
    });
}
    function view_detail(id) {
      $.post("phpajex/itemdetail.php", {
        search_term3: id
      }, function(data) {
        if (data.length > 0) {
          $("#myModalLabel").html('Item Details');
          $("#mbo").html(data);
        }

      })
      document.getElementById("info2").style.display = "block";
    }

    function getcode() {
      if (event.key === 'Enter') {
        event.preventDefault();
        var search_val2 = document.getElementById('search_code').value;
        var cat_id = document.getElementById('date_type').value;
        var fdate = document.getElementById('from_date').value;
        var tdate = document.getElementById('to_date').value;
        $.post("phpajex/getdetail_code.php", {
          search_term: search_val2,
          cat_id: cat_id,
          fdate: fdate,
          tdate: tdate
        }, function(data) {
          if (data.length > 0 && data != 0) {
            $('#code_id').html(data.trim());
          }
          adjust();
        });
      }
    }
  </script>

  <body class="nav-md">
    <div class="container body">
      <div class="main_container collapsed">
        <?php
          if(isset($_GET['errorMessage'])){
            ?>
            <script>
              showAlert("warning", '<?=$_GET['errorMessage'];?>');
            </script>
            <?php
          }else if(isset($_GET['successMessage'])){
            ?>
            <script>
              showAlert("success", '<?=$_GET['successMessage'];?>');
            </script>
            <?php
          }
        ?>
        <?php // include("production/navigations.php"); ?>
        <!-- top navigation -->
        <!-- /top navigation -->
        <!-- page content -->
        <?php // include("production/header.php");
        ?>
      <div class="left-div" id="leftDiv">
        <?php include("production/sideBarNew.php"); ?>
      </div>
      <div class="right-div" id="rightDiv">
      <button type="button" onclick="openSideBar();" id="forMobile" style="z-index:999;" class="btn btn-lg btn-dark">&#9776;</button>
        <?php

                                                        include('production/' . $action . '.php');
                                                        //include("production/footer.php"); ?>
      </div>
    </div>
    </div>
    <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true" id="info2">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h4 class="modal-title" id="myModalLabel"></h4>
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
            </button>
          </div>
          <div class="modal-body">
            <div id="mbo"></div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
    <div class="show">
      <div class="overlay"></div>
      <div class="img-show">
        <span></span>
        <img src="">
      </div>
    </div>
    <?php include("production/script.php"); ?>
    <script>
 



function setStatusUpdate(tblName, IdName, productId, status){
        $.ajax({
            type: "post",
            url: "ajax/updateStatus.php",
            data: {productId: productId, status: status, tableName: tblName, tableAutoName: IdName},
            success: function (response) {
                if(response=='1'){
                    Swal.fire({
                        icon: 'success', // 'success', 'error', 'warning', 'info', etc.
                        title: 'Status Updated Successfully!',
                        showConfirmButton: true, // Display the OK button
                        allowOutsideClick: true, // Prevent closing by clicking outside the alert
                        allowEscapeKey: true, // Prevent closing by pressing the Esc key
                    }).then((result) => {
                        if (result['isConfirmed']) {
                            location.reload();
                        }
                    });
                }else{
                    showAlert('warning',"Status Not Updated Successfully!");
                }
            }
        });
    }

    
 </script><script>
function openSideBar(){
    $("#leftDiv").show();
    $(".main_container").removeClass("collapsed");
    $("#nav-toggle").prop("checked", false);
    $("button#forMobile").hide();
}

function closeSideBar(){
    $("#leftDiv").hide();
    $(".main_container").addClass("collapsed");
    $("#nav-toggle").prop("checked", true);
    $("button#forMobile").show();
}
</script>
  </body>

  </html>
<?php } ?>