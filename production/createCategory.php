<style>
    /* Styles for the modal container */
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

    /* Styles for the modal content */
    .modal-content {
        background-color: #fefefe;
        margin: 10% auto;
        padding: 20px;
        border: 1px solid #888;
        border-radius: 5px;
        width: 80%;
        max-width: 600px;
        box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2);
    }
    

    /* Styles for the close button */
    .close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 24px;
        font-weight: bold;
        color: #888;
        cursor: pointer;
    }

    .close:hover {
        color: #555;
    }
</style>
<div class="right_col" role="main">
    <div class="">
        <div class="page-title">
            <div class="title_left">
                <h3>Product Management</h3>
            </div>
        </div>
        <div class="clearfix"></div>
        <div class="row">
            <div class="col-md-12 col-sm-12">

                <div class="x_panel">
                <div id="unitForm" style="display:none;">
                    <div class="x_title">
                        <h2>Unit Detail</h2>
                        <button type="button" class="btn btn-danger" style="float:right;" onclick="$('#unitForm').hide();$('#unitAddButton').show();" title="Close Unit Form">X</button>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="container">
                            <form id="unitForm" class="form-group" action="post/addCat.php" method="post">
                                <label class="form-label" for="nameUnit">Unit Name:</label>
                                <input class="form-control" type="text" id="nameUnit" name="nameUnit" required><br><br>
                                <div class="container" style="text-align: center;">
                                    <button class="btn btn-lg btn-outline-success" type="submit" name="submitUnit" id="submitUnit">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div></div>
                    <div id="catForm" style="display:none;">
                    <div class="x_title">
                        <h2>Category Detail</h2>
                        <button type="button" class="btn btn-danger" style="float:right;" onclick="$('#catForm').hide();$('#catAddButton').show();" title="Close Catgory Form">X</button>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="container">
                            <form id="categoryForm" class="form-group" action="post/addCat.php" method="post">
                                <label class="form-label" for="nameCat">Category Name:</label>
                                <input class="form-control" type="text" id="nameCat" name="nameCat" required><br><br>
                                <div class="container" style="text-align: center;">
                                    <button class="btn btn-lg btn-outline-success" type="submit" name="submitCat" id="submitCat">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div></div>
                    <div class="x_title">
                        <h2  style="color:black!important;">Category List</h2>
                        <button type="button" class="btn btn-success" id="catAddButton" style="float:right;" onclick="$('#catForm').show();$('#catAddButton').hide();" title="Add Category">Add Category</button>
                        <button type="button" class="btn btn-info" id="unitAddButton" style="float:right;" onclick="$('#unitForm').show();$('#unitAddButton').hide();" title="Add Unit">Add Unit</button>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content table-responsive">
                    <table class="table table-bordered display">
                            <thead>
                            <tr>
                                    <th>S.No.</th>
                                    <th>Category Name</th>
                                    <th>Status</th>
                                </tr>
                                <tr class='filters'>
                                    <th>S.No.</th>
                                    <th>Category Name</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($conn, "SELECT * FROM tbl_category WHERE status='Active'");
                                $counter = 1;
                                while($row = mysqli_fetch_assoc($query)){
                                    ?>
                                        <tr>
                                            <td><?=$counter;?></td>
                                            <td><?=$row['name'];?></td>
                                            <td><?=$row['status'];?></td>
                                        </tr>
                                    <?php
                                    $counter++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                 <!-- <div class="x_panel">
                    <div id="prodForm" style="display:none;">
                    <div class="x_title">
                        <h2>Product Detail</h2>
                        <button type="button" class="btn btn-danger" style="float:right;" onclick="$('#prodForm').hide();$('#prodAddButton').show();" title="Close Product Form">X</button>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content">
                        <div class="container table-responsive">
                            <form id="productForm" class="form-group" action="post/insert_product.php" method="post">
                                <input type="hidden" name="prodTono" value='1' id="prodTono">
                                <table id="productTable" class="table table-bordered" style="table-layout:fixed;">
                                    <thead>
                                        <tr>
                                            <th>Category</th>
                                            <th>Product Name</th>
                                            <th>Unit</th>
                                            <th>Material Type</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr id='1'>
                                            <td>
                                                <select name='sel_cat1' id='sel_cat1' class='form-control select2' style="width:100%;" required>
                                                    <option value=''>Select</option>
                                                    <?php 
                                                    $query = mysqli_query($conn, "SELECT * FROM tbl_category WHERE status='Active'");
                                                    while($row = mysqli_fetch_assoc($query)){
                                                        ?>
                                                        <option value='<?=$row['id'];?>'><?=$row['name'];?></option>
                                                        <?php
                                                    }
                                                     ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="text" name="nameProd1" id="nameProd1" class='form-control' required>
                                            </td>
                                            <td>
                                                <select name="unit1" id="unit1" style="width:100%;" class='form-select select2' required>
                                                    <option value="">Select</option>
                                                    <?php
                                                        $query = mysqli_query($conn, "SELECT * FROM tbl_unit");
                                                        while($row = mysqli_fetch_assoc($query)){
                                                            ?>
                                                            <option value="<?=$row['id'];?>"><?=$row['unit_name'];?></option>
                                                            <?php
                                                        }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                            <select name="type1" id="type1" style="width:100%;" class='form-select select2' required>
                                                    <option value="">Select</option>
                                                    <option value="raw">Raw</option>
                                                    <option value="ready">Ready</option>
                                                </select>
                                            </td>
                                            <td>
                                                <button type="button" title="Add Row" name="addProd1" id="addProd1" onclick="addProd()" class="btn btn-sm btn-primary">+</button>
                                                <!-- <button type="button" title="Add Row" name="addProd1" id="addProd1" onclick="addProd(1)" class="btn btn-sm btn-danger">-</button> -->
                      <!--                      </td>
                                        </tr>
                                    </tbody>
                                </table>
                                <div class="container" style="text-align:center;">
                                    <button type="submit" name="submitProduct" id="submitProduct" class="btn btn-lg btn-outline-success">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    </div>

                    <div class="x_title">
                        <h2>Product List</h2>
                        <button type="button" class="btn btn-success" id="prodAddButton" style="float:right;" onclick="$('#prodForm').show();$('#prodAddButton').hide();" title="Add Products">Add Product</button>
                        <div class="clearfix"></div>
                    </div>
                    <div class="x_content table-responsive">
                        <table id="productListTable" class="table table-bordered display">
                                    <thead>
                                        <tr>
                                            <th>S.No.</th>
                                            <th>Name</th>
                                            <th>Unit</th>
                                            <th>Material Type</th>
                                            <th>Price</th>
                                            <th>BarCode</th>
                                        </tr>
                                        <tr class="filters">
                                            <th>S.No.</th>
                                            <th>Name</th>
                                            <th>Unit</th>
                                            <th>Material Type</th>
                                            <th>Price</th>
                                            <th>BarCode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $products = mysqli_query($conn, "SELECT * FROM tbl_product WHERE status='Active'");
                                        $count = 1;
                                        $currentDate = date("Y-m-d");
                                        while ($product = mysqli_fetch_assoc($products)) {
                                        ?>
                                            <tr>
                                                <td><?= $count; ?></td>
                                                <td><?= $product['name']; ?></td>
                                                <?php $getUnit = mysqli_query($conn, "SELECT * FROM tbl_unit WHERE id='".$product['unit_id']."'");
                                                $getUnit1 = mysqli_fetch_assoc($getUnit);?>
                                                <td><?= $getUnit1['unit_name']; ?></td>
                                                <td><?= ucwords($product['type']); ?></td>
                                                <?php 
                                                    $query = mysqli_query($conn, "SELECT * FROM tbl_mrp WHERE prod_id='".$product['id']."' AND (apply_date<'".$currentDate."' OR apply_date='".$currentDate."') ORDER BY apply_date DESC LIMIT 0,1");
                                                    $queryRes = mysqli_fetch_assoc($query);
                                                    if($queryRes){
                                                        echo "<td>".$queryRes['mrp']."</td>";
                                                    }else{
                                                        echo "<td>Not Available</td>";
                                                    }
                                                ?>
                                                <td><img src="<?= $product['barcode']; ?>" style="width:75px;" onerror="this.src='barcodes/image_not_available.png'"></td>
                                            </tr>
                                        <?php $count++;
                                        } ?>
                                    </tbody>
                                </table>
                    </div> -->

                </div>
            </div>
        </div>
    </div>
</div>

<!-- The Modal -->
<div id="myModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Update Category</h2>
        <hr>
        <div class="container" style="text-align:center;display:flex;justify-content:center;">
        <form action="post/update_product.php" method="post"></form>
        </div>
    </div>
</div>

<!-- The Modal -->
<div id="myModal2" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Update Product</h2>
        <hr>
        <div class="container" id="modalContent">
        <form action="post/update_category.php" method="post"></form>
        </div>
    </div>
</div>

<script>
    window.addEventListener("load", function() {
        $(".amounts").inputmask({
            alias: "decimal",
            integerDigits: 10,
            digits: 2,
            allowMinus: true,
            digitsOptional: false,
            placeholder: "0"
        });
    });

    function addProd(){
        var a = Number($("#prodTono").val());
        var b = a+1;
        var markup = "<tr id='"+b+"'><td><select name='sel_cat"+b+"' id='sel_cat"+b+"' class='form-control select2' style='width:100%;' required><option value=''>Select</option></select></td><td><input type='text' name='nameProd"+b+"' id='nameProd"+b+"' class='form-control' required></td><td><select style='width:100%;' name='unit"+b+"' id='unit"+b+"' class='form-select select2' required><option value=''>Select</option></select></td><td><select style='width:100%;' name='type"+b+"' id='type"+b+"' class='form-select select2' required><option value=''>Select</option><option value='raw'>Raw</option><option value='ready'>Ready</option></select></td><td><button type='button' title='Add Row' name='addProd"+b+"' id='addProd"+b+"' onclick='addProd()' class='btn btn-sm btn-primary'>+</button><button type='button' title='Remove Row' name='removeProd"+b+"' id='removeProd"+b+"' onclick='removeProd("+b+")' class='btn btn-sm btn-danger'>-</button></td></tr>";
        $("#productTable tbody").append(markup);
        $(".amounts").inputmask({
            alias: "decimal",
            integerDigits: 10,
            digits: 2,
            allowMinus: true,
            digitsOptional: false,
            placeholder: "0"
        });
        getCats(b);
        getUnits(b);
        $("#prodTono").val(b);
        $("#sel_cat"+b).select2();
        $("#unit"+b).select2();
        $("#type"+b).select2();
    }

    function removeProd(a) {
		var u = document.getElementById('prodTono').value;
		var b = Number(u) - 1;
		$('#productTable tr#' + a).remove();
		// document.getElementById('prodTono').value = b;
	}

    function getCats(id){
        $.ajax({
            type: "post",
            url: "ajax/getcategory.php",
            success: function (response) {
                $("#sel_cat"+id).html(response);
            }
        });
    }

    function getUnits(id){
        $.ajax({
            type: "post",
            url: "ajax/getUnits.php",
            success: function (response) {
                $("#unit"+id).html(response);
            }
        });
    }

    // $(document).ready(function() {
    //     // Initialize DataTables for all tables with the "display" class
    //     var tables = $('.display').DataTable({
    //         // Enable sorting
    //         bSort: false,
    //     });

    //     // Add individual search filters to the second row of each table's header
    //     $('.display thead tr.filters th').each(function() {
    //         var title = $(this).text();
    //         var table = $(this).closest('table').DataTable(); // Get the DataTable instance for this table
    //         $(this).html('<input type="text" class="form-control column-filter" placeholder="Search ' + title + '" style="width:70%;">');
    //     });

    //     // Apply individual column search when input fields change
    //     $('.column-filter').on('keyup change', function() {
    //         var columnIndex = $(this).closest('th').index();
    //         var table = $(this).closest('table').DataTable();
    //         table.column(columnIndex).search(this.value).draw();
    //     });
    // });

    // Get the modal and button elements
    var modal = document.getElementById("myModal");
    var closeBtn = document.getElementsByClassName("close")[0];


    // Open the modal when the button is clicked
    function openModal(id) {
        var due = Number($("#due_amount"+id).val());
        var sec = Number($("#sec_amount"+id).val());
        var net = Number($("#net_amount"+id).val());
        $("#netTotalModal").val(net);
        $("#dueModal").val(due);
        $("#secModal").val(sec);
        $("#bookingIdModal").val(id);
        modal.style.display = "block";
    }

    // Close the modal when the close button is clicked
    closeBtn.onclick = function() {
        modal.style.display = "none";
    }

    var modal2 = document.getElementById("myModal2");
    var closeBtn2 = document.getElementsByClassName("close")[1];

    closeBtn2.onclick = function() {
        modal2.style.display = "none";
    }

    // Close the modal when the user clicks outside of it
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }

        if (event.target == modal2) {
            modal2.style.display = "none";
        }
    }


    function openModal2(value,billNo){
        $.ajax({
          type: "post",
          url: "phpajex/payment_history.php",
          data: {value: value},
          success: function (response) {
            if(response.trim()!=""){
                $("#modalContent").html(response);
                $("table.display").DataTable();
            }
          }
        });
        $("#billNoModal").html(billNo);
        modal2.style.display = "block";
      }
</script>