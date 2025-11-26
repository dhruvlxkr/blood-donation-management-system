<style>
 .right_col{
     color:black;
 }   
</style>
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h6 style="color:black;">Add User</h6>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12 col-sm-12">
                <div class="x_panel">
                <div id="userForm">
                    <div class="x_title">
                        <h2>User Detail</h2>
                        <a href="admin.php?action=manage_users" class="btn btn-danger" style="float:right;" title="Go To User List Page.">X</a>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="container">
                            <form id="userForm" class="form-group" action="post/addCreds.php" method="post" style="text-align:center;" enctype="multipart/form-data">
                            <input type="hidden" name="tono" id="tono" value="1">
                                <div class="container table-responsive">
                                    <table id="userCreateTable" class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Mobile</th>
                                                <th style="display:none;">Current Address</th>
                                                <th>Permanent Address</th>
                                                <th>Aadhar</th>
                                                <th style="display:none;">Driving License</th>
                                                <th>Role</th>
                                                <th>Password</th>
                                                
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr id="1">
                                                <td style="padding-left:0px;padding-right:0px;"><input style='padding-left:2px;padding-right:2px;' tabindex="1" type="text" name="name1" id="name1" class="form-control" placeholder="Enter Name" required></td>
                                                <td style="padding-left:0px;padding-right:0px;"><input style='padding-left:2px;padding-right:2px;' tabindex="2" type="email" name="email1" id="email1" class="form-control" placeholder="Enter Email" required></td>
                                                <td style="padding-left:0px;padding-right:0px;"><input style='padding-left:2px;padding-right:2px;' type="tel" tabindex="3" name="mobile1" id="mobile1" class="form-control" placeholder="Enter Mobile No." ></td>
                                                <td style="display:none;" ><input style='padding-left:2px;padding-right:2px;' type="text" name="caddress1" id="caddress1"  tabindex="4" class="form-control" placeholder="Enter Current Address" ></td>
                                                <td style="padding-left:0px;padding-right:0px;"><textarea rows="1" style='padding-left:2px;padding-right:2px;' tabindex="5" type="text" name="paddress1" id="paddress1" class="form-control" placeholder="Enter Permanent Address" ></textarea></td>
                                                <td style="padding-left:0px;padding-right:0px;"><input style='padding-left:2px;padding-right:2px;' type="text" tabindex="6" name="aadhar1" id="aadhar1" class="form-control" placeholder="Enter Aadhar No." ></td>
                                                <td style="display:none;"><input style='padding-left:2px;padding-right:2px;' type="text" name="license1" tabindex="7" id="license1" class="form-control" placeholder="Enter Driving License No." ></td>
                                                <td style="padding-left:0px;padding-right:0px;">
                                                    <select style='padding-left:2px;padding-right:2px;' tabindex="8" name="role1" id="role1"  style="width:100%;" required>
                                                <option value="">Select Role</option>
                                                <?php
                                                if($_SESSION['login_id']=='1'){
                                                    $getRole = mysqli_query($conn, "SELECT * FROM tbl_role where status='Active' and role!='Admin' and role!='Customer'");
                                                }else{
                                                    $getRole = mysqli_query($conn, "SELECT * FROM tbl_role WHERE id!='1' and status='Active' and role!='Admin' and role!='Customer'");
                                                }
                                                    while ($row = mysqli_fetch_assoc($getRole)) {
                                                        ?>
                                                        <option value="<?=$row['id'];?>"><?=$row['role'];?></option>
                                                        <?php
                                                    }
                                                ?>
                                            </select></td>
                                            <td style="padding-left:0px;padding-right:0px;"><input style='padding-left:2px;padding-right:2px;' tabindex="9" type="password" name="pass1" id="pass1" class="form-control" placeholder="Enter Password" required></td>
                                            
                                            <td style="padding-left:0px;padding-right:0px;"><button type="button" onclick="addRow();" class="btn btn-outline-primary" tabindex="11" title="Add Row">+</button></td>
                                           <input id="tabvalue" name="tabvalue" value="12" type="hidden"> 
                                           
                                            </tr>
                                        </tbody>
                                    </table>
                                    </div>
                                </div>
                                <div style="text-align: center;">
                                    <button class="btn btn-lg btn-outline-success" type="submit" name="submitUser" id="submitUser" style="margin-top:20px;">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/tom-select/2.3.1/js/tom-select.complete.min.js" integrity="sha512-zdXqksVc9s0d2eoJGdQ2cEhS4mb62qJueasTG4HjCT9J8f9x5gXCQGSdeilD+C7RqvUi1b4DdD5XaGjJZSlP9Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
 function getRoles(id){
     
        $.ajax({
            type: "post",
            url: "ajax/getRoles.php",
            success: function (response) {
                $("#role"+id).html(response);
                 new TomSelect("#role"+id, {
       selectOnTab : true
   });
tom.settings.placeholder = "Select role";
tom.inputState();
            }
        });
    }
    function addRow(){
        var a = Number($("#tono").val());
        var b = a+1;
        var tab=document.getElementById('tabvalue').value;
        var rowHtml = "<tr id='"+b+"'><td style='padding-left:0px;padding-right:0px;'><input type='text' tabindex='"+tab+"' style='padding-left:2px;padding-right:2px;' name='name"+b+"' id='name"+b+"' class='form-control' placeholder='Enter Name' required></td><td style='padding-left:0px;padding-right:0px;'><input type='email' tabindex='"+tab+"' style='padding-left:2px;padding-right:2px;' name='email"+b+"' id='email"+b+"' required class='form-control' placeholder='Enter Email' ></td><td style='padding-left:0px;padding-right:0px;'><input type='tel' tabindex='"+tab+"' style='padding-left:2px;padding-right:2px;' name='mobile"+b+"' id='mobile"+b+"' class='form-control' placeholder='Enter Mobile No.' ></td><td style='display:none;'><input type='text' tabindex='"+tab+"' style='padding-left:2px;padding-right:2px;' name='caddress"+b+"' id='caddress"+b+"' class='form-control' placeholder='Enter Current Address' ></td><td style='padding-left:0px;padding-right:0px;'><textarea rows='1' type='text' tabindex='"+tab+"' style='padding-left:2px;padding-right:2px;' name='paddress"+b+"' id='paddress"+b+"' class='form-control' placeholder='Enter Permanent Address' ></textarea></td><td style='padding-left:0px;padding-right:0px;'><input type='text' tabindex='"+tab+"' style='padding-left:2px;padding-right:2px;' name='aadhar"+b+"' id='aadhar"+b+"' class='form-control' placeholder='Enter Aadhar No.' ></td><td style='display:none;'><input type='text' style='padding-left:2px;padding-right:2px;' name='license"+b+"' id='license"+b+"' class='form-control' placeholder='Enter Driving License No.' ></td><td style='padding-left:0px;padding-right:0px;'><select name='role"+b+"' tabindex='"+tab+"' style='padding-left:2px;padding-right:2px;' id='role"+b+"'  style='width:100%;' required></select></td><td style='padding-left:0px;padding-right:0px;'><input style='padding-left:2px;padding-right:2px;' tabindex='"+tab+"' type='password' name='pass"+b+"' id='pass"+b+"' class='form-control' placeholder='Enter Password' required></td><td style='padding-left:0px;padding-right:0px;'><button type='button' onclick='addRow();' tabindex='"+tab+"' class='btn btn-outline-primary' title='Add Row'>+</button><button type='button' tabindex='"+tab+"' onclick='removeRow("+b+");' class='btn btn-outline-danger' title='Remove Row' style='font-size:20px;'>-</button></td></tr>";
        $("#userCreateTable tbody").append(rowHtml);
        getRoles(b);
        
      //  $("#role"+b).select2();
        $("#tono").val(b);
    }

   

    function removeRow(id){
        $('#userCreateTable tr#' + id).remove();
    }
</script>

 <script>
   new TomSelect("#role1", {
       selectOnTab : true
       
   });
tom.settings.placeholder = "Select role";
tom.inputState();
</script>