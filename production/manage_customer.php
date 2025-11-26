
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
           
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">

                    <div class="x_title">
                        <h2>Customer List</h2>
                        
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="table-responsive">
                            <table class="table display table-bordered">
                                <thead>
                                    <tr>
                                        <th>S.No.</th>
                                        <th>Mobile No</th>
                                        
                                    </tr>
                                    <tr class="filters">
                                        <th>S.No.</th>
                                        <th>Mobile</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $counter = 1;
                                        $query = mysqli_query($conn, "SELECT mobile_no FROM tbl_login where type_user='Customer' and status='Active'");
                                        while( $row = mysqli_fetch_array($query) ){
                                           
                                            
                                            ?>
                                                <tr>
                                                    <td><?=$counter;?></td>
                                                   
                                                    <td><?=$row['mobile_no']!=""?$row['mobile_no']:"Not Available";?></td>
                                                    
                                                   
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
