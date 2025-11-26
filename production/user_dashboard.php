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
    <!-- Custom CSS --><?php include("../head.php");
  ?>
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


    </style>
</head>
<body>

<div class="container">
<h3 class="text-center h3 " style="color:red"> <a href="userdonatlist.php" class="btn btn-danger" style="float:left">List</a>Welcome  <a href="../logout.php" class="btn btn-danger" style="float:right">Sign Out</a><br></h3>
     <h4 class="text-center " ><b style="text-transform:capitalize;color:#000"> <?= htmlspecialchars($data['name'])?> <?=$data['member_id']!=''?'('.$data['member_id'].')':''; ?></b>  </h4>
    <h6>Please fill blood donation detail</h6>
   <div class="x_content">
    <form action="../post/insert_donation.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="user_id" value="<?= $mobile ?>">
    

        <div class="mb-3">
            <label for="bloodgroup" class="form-label">Blood Group</label>
            <input type="text" class="form-control" id="bloodgroup" name="bloodgroup" value="<?= htmlspecialchars($data['bloodgroup']) ?>" <?= empty($data['bloodgroup']) ? '' : 'readonly' ?> required>
        </div>

        <div class="mb-3">
            <label for="hospital_name" class="form-label required">Donation Place</label>
            <input type="text" class="form-control" id="hospital_name" name="hospital_name" required>
        </div>
        

        <div class="mb-3">
            <label for="donated_date" class="form-label required">Donation Date</label>
            <input type="date" class="form-control" id="donated_date" name="donated_date" required >
        </div>

        <div class="mb-3">
            <label for="donated_date" class="form-label required">Blood Type</label>
            <select class="form-control" id="blood_type" name="blood_type" >
                <option value="">Select Blood Type</option>
                <option value="SDP Donation">SDP Donation</option>
                <option value="Blood Donation">Blood Donation</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="donated_image" class="form-label">Upload Image</label>
            <input type="file" class="form-control" id="donated_image" name="donated_image" >
        </div>

        <button type="submit" class="btn btn-danger" name="user_donate">Submit</button>
    </form>
</div>
</div> <?php include("../script.php"); ?>
<!-- Bootstrap JS (optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
