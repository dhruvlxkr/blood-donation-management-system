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
    <title>Thank You</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<!-- Modal -->
<div class="modal fade show" id="thankYouModal" tabindex="-1" style="display:block;" aria-labelledby="thankYouModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="thankYouModalLabel">❤️ Thank You for Donating!</h5>
      </div>
      <div class="modal-body text-center">
        <p>Your donation means the world to someone in need.</p>
        <p>We appreciate your kindness and bravery.</p>
        <p><strong>You will be redirected to your donation list in <span id="timer">10</span> seconds...</strong></p>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


<script>
    let seconds = 10;
    const timerSpan = document.getElementById('timer');
    const interval = setInterval(() => {
        seconds--;
        timerSpan.textContent = seconds;
        if (seconds <= 0) {
            clearInterval(interval);
            window.location.href = "userdonatlist.php";
        }
    }, 1000);
</script>

</body>
</html>
