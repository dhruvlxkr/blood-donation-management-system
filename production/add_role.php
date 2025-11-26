<style>
 .right_col{
     color:black;
 }   
</style>
<script>
    function getrole(){
        var role=document.getElementById('nameRole').value;
        if(role!=''){
            $.post("ajax/role.php", {role : role}, function(datarol){ 
    if (datarol.length>0&&datarol!=0){ 
        Swal.fire({
            title: "<strong>This role is already available.</strong>",
            icon: "info",
            html: ``,
            showCloseButton: false,
            showCancelButton: false,
            focusConfirm: false,
            confirmButtonText: `<i class="fa fa-thumbs-up"></i> Ok`,
            confirmButtonAriaLabel: "Thumbs up, great!",
            allowOutsideClick: false,
            allowEscapeKey: false,
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
               document.getElementById('nameRole').value=''; 
            } 
        });
    } 
   });
        }
    }
</script>
<div class="right_col" role="main">
    
        <div class="page-title">
            <div class="title_left">
                <h6>Add Role</h6>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                    <div id="roleForm">
                        <div class="x_title">
                            <h2>Role Detail</h2>
                            <a href="admin.php?action=manage_role" class="btn btn-danger" style="float:right;" title="Go To Role List Page.">X</a>
                            <div class="clearfix"></div>
                        </div>
                        <div class="x_content">
                            <div class="container">
                                
                                <form id="roleForm" class="form-group" action="post/addCreds.php" method="post">
                                    <label class="form-label" for="nameRole">Role Name:</label>
                                    <input list="browsers" class="form-control" id="nameRole" name="nameRole"  tabindex="1" required onchange="getrole();">

<datalist id="browsers">
  <?php 
  $getrole=mysqli_query($conn,"SELECT * from tbl_role where status='Active' ");
  if(($getrole)>0){
       while($getrol1=mysqli_fetch_array($getrole,MYSQLI_ASSOC)){ ?>
        <option value="<?=$getrol1['role'];?>"><?=$getrol1['role'];?></option>   
       <?php }
  }?>
</datalist><br><br>
                                    <div class="container" style="text-align: center;">
                                        <button class="btn btn-lg btn-outline-success" type="submit"  tabindex="2" name="submitRole" id="submitRole">Submit</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
