<?php

include("../db_power.php");
$doner = isset($_GET['doner']) ? $_GET['doner'] : '';
$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';
$hospital = isset($_GET['hospital']) ? $_GET['hospital'] : '';

$donorf = $dated = $hospitalf = "";


if($doner != ''){
    $donorf = " AND personal_id='$doner'";
}
if($hospital != ''){
    $hospitalf = " AND hospital_name='$hospital'";
}
if($from_date != '' && $to_date != ''){
    $dated = " AND donated_date BETWEEN '$from_date' AND '$to_date'";
} else if($from_date != ''){
    $dated = " AND donated_date = '$from_date'";
} else if($to_date != ''){
    $dated = " AND donated_date = '$to_date'";
}


$query = mysqli_query($conn, "SELECT * FROM donation_detail WHERE status='Active' $donorf $hospitalf $dated");


header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=Donation_Detail_'.date('Y-m-d').'.csv');

$output = fopen("php://output", "w");


fputcsv($output, ['Donor Name', 'Mobile No.', 'Blood Group', 'Hospital', 'Hospital Address', 'Donation Date', 'Image', 'Blood Type']);


while($row = mysqli_fetch_array($query, MYSQLI_ASSOC)) {
    $donor = mysqli_query($conn, 'SELECT * FROM personal_detail WHERE status="Active" AND id="'.$row['personal_id'].'"');
    $donorrow = mysqli_fetch_array($donor, MYSQLI_ASSOC);

    fputcsv($output, [
        $donorrow['name'],
        $donorrow['mobile_no'],
        $row['blood_group'],
        $row['hospital_name'],
        $row['donated_at_hospital'],
        date('d-m-Y', strtotime($row['donated_date'])),
        $row['img'],
        $row['blood_type'],
       
    ]);
}

fclose($output);

exit;
?>
