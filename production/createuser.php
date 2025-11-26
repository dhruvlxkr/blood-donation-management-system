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
    #donortable tr,th,td{
        padding:1px !important;
    }
    .x_panel{
        padding:0;
    }
   
    </style>

    <div class="right_col" role="main">
        <div class="page-title">
            <div class="title_left">
                <h3 class="text-danger">Create Donor</h3>
            </div>
        </div>


        <div class="x_panel"> <div class="mb-3">
        <a href='admin.php?action=dashboard' class="btn btn-danger float-right" title="Back" id="createuser">Back
        </a>
        
    </div>
        <div class="x_content table-responsive">
            <form action="post/multidonorinsert.php" method="POST" enctype="multipart/form-data">
    
                <table id="donortable" class="table table-bordered" >
                    <thead>
                        <tr >
                            <th style="text-align: center!important;">Name </th>
                            <th style="text-align: center!important;">Mobile No.</th>
                            <th style="text-align: center!important;">Address</th>
                            <th style="text-align: center!important;">Member Id</th>
                            <th style="text-align: center!important;">Aadhar No.</th>
                            <th style="text-align: center!important;">DOB</th>
                            <th style="text-align: center!important;">Img</th>
                            <th style="text-align: center!important;" >Blood Group</th>  
                            <th style="text-align: center!important;">Add Row</th> 
                        </tr>
                        <?php $count = 1 ?>
                    </thead>
                    <tbody >
                        <input type="hidden" id="tono" name="tono" value="1">
                    <tr id="1">
                        <td><input type="text" name="name1" class="form-control" id="name1" placeholder="Donor Name"></td>
                        <td><input type="text" name="mobile1" class="form-control" id="mobile1" placeholder="Mobile No."></td>
                        <td><input type="text" name="address1" class="form-control" id="address1" placeholder="Address"></td>
                        <td><input type="text" name="memberid1" class="form-control" id="memberid1" placeholder="Member Id"></td>
                        <td><input type="text" name="aadharno1" class="form-control" id="aadharno1" placeholder="Aadhar Card No."></td>
                        <td><input type="text" name="dob1" class="form-control" id="dob1" placeholder="Date of Birth"></td>
                        <td><input type="file" name="image[]" class="form-control" id="image[]"></td>
                        <td><input type="text" name="bloodgroup1" class="form-control" id="bloodgroup1" placeholder="Blood Group"></td>
                        <td><button type="button" id="add_row" name="add row" onclick="addrow()" class="btn btn-danger"><i class="fa fa-plus" ></i></button></td>
                    </tr>
                    
                    
                    </tbody>
                    
                </table>   
                
                <div style="text-align:center"> 
                <input type="submit" class="btn btn-danger "  id="donor_sub" name="donor_sub" value="Submit">
                </div>
                </form>
            </div>
        </div>

    
    </div>


    <script>
        function addrow(){
        var tno  = document.getElementById('tono').value;
        var b = Number(tno) +1;
        markup1 = "<tr id="+b+"><td><input type='text' name='name"+b+"' class='form-control' id='name"+b+"' placeholder='Donor Name'></td><td><input type='text' name='mobile"+b+"' class='form-control' id='mobile"+b+"' placeholder='Mobile No.'></td><td><input type='text' name='address"+b+"' class='form-control' id='address"+b+"' placeholder='Address'></td><td><input type='text' name='memberid"+b+"' class='form-control' id='memberid"+b+"' placeholder='Member Id '></td><td><input type='text' name='aadharno"+b+"' class='form-control' id='aadharno"+b+"' placeholder='Aadhar Card No.'></td><td><input type='text' name='dob"+b+"' class='form-control' id='dob"+b+"' placeholder='Date Of Birth'></td><td><input type='file' name='image[]"+b+"' class='form-control' id='image[]"+b+"' ></td><td><input type='text' name='bloodgroup"+b+"' class='form-control' id='bloodgroup"+b+"' placeholder='Blood Group'></td><td><button type='button' id='add_row' name='add row' onclick='addrow()' class='btn btn-danger'><i class='fa fa-plus'></i></button><button type='button' id='remove_row' name='remove row' onclick='remove("+b+")' class='btn btn-danger'><i class='fa fa-minus'></i></button></td>";
        
        document.getElementById('tono').value=b;
        $("#donortable tbody").append(markup1);
        }

        function remove(rowId){
            
            var b = document.getElementById("tono").value;
            c = b - 1;
            document.getElementById("tono").value = c;
            document.getElementById('name'+rowId).value='';
            document.getElementById('mobile'+rowId).value='';
            document.getElementById('address'+rowId).value='';
            $("#donortable tbody tr#" + rowId).remove();
        }
        
    </script>
