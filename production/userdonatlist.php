<?php
include '../db_power.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$mobile = $_SESSION['user_id'];
$query = mysqli_query($conn, "SELECT * FROM personal_detail WHERE id = '$mobile'");
$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blood Donation Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
      <?php include("../head.php");
  ?>
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #fff;
           
        }
h6 {
    
    color:red;
}
  .required:after {
    content:" *";
    color: red;
  }

.dt-buttons{display:none;}
    </style>
</head>
<body>
<div class="container">

    <h3 class="text-center h3 " style="color:red"> <a href="user_dashboard.php" class="btn btn-danger" style="float:left">Home</a>Welcome  <a href="../logout.php" class="btn btn-danger" style="float:right">Sign Out</a><br></h3>
     <h4 class="text-center " ><b style="text-transform:capitalize;color:#000"> <?= htmlspecialchars($data['name'])?> <?=$data['member_id']!=''?'('.$data['member_id'].')':''; ?></b>  </h4>
     <h4 style="color:red"class="text-center">Donation List</h4>
    <div class="x_content table-responsive">
    <table class="table table-bordered ">
      <thead>
        <th>Image</th>
        <th>Detail</th>
        
      </thead>
      <tbody>
        <?php $count=1;
        $donarq = mysqli_query($conn,"SELECT * FROM donation_detail WHERE personal_id='".$data['id']."'");
        if($rownum = mysqli_num_rows($donarq)>0){
            while($rows = mysqli_fetch_array($donarq,MYSQLI_ASSOC)){
        ?>
        <tr>
             <td><img src="../img/<?=$rows['img']!=''?$rows['img']:'../img/Sample_Donation.jpg'; ?>" width="100px" height="100px" alt="Doner Pic"></td>
           
            <td><b>Donation Place:</b> <?php echo $rows['hospital_name']; ?><br>
            <b>Blood Type:</b> <?php echo $rows['blood_type']; ?><br>
            <b>Date:</b> <?=($rows['donated_date']!=''?date('d-m-Y',strtotime($rows['donated_date'])):''); ?><br>
            <b>Blood Group:</b> <?php echo $rows['blood_group']; ?></td>
          
           
           
        </tr>
        <?php 
            }}
        ?>
      </tbody>
    </table>
    </div>
</div>

<!-- Bootstrap JS (optional) -->

  <?php include("../script.php"); ?>
</body>
</html>
