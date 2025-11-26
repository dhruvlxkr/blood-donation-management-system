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


$query = mysqli_query($conn, "SELECT * FROM donation_detail WHERE status = 'Active' $donorf $hospitalf $dated");

$html = "<table border='1'>";
$html .= "<tr><th>Sr.</th><th>Donor Name</th><th>Mobile No.</th><th>Hospital Name</th><th>Hospital Address</th><th>Blood Group</th><th>Blood Type</th><th>Donation Date</th></tr>";
$count = 1;
while($row = mysqli_fetch_array($query, MYSQLI_ASSOC)) {
    $donor = mysqli_query($conn, 'SELECT * FROM personal_detail WHERE status="Active" AND id="'.$row['personal_id'].'"');
    $donorrow = mysqli_fetch_array($donor, MYSQLI_ASSOC);
   
    $html .= "<tr>
    <td>".$count++."</td>
        <td>".$donorrow['name']."</td>
        <td>".$donorrow['mobile_no']."</td>
        <td>".$row['hospital_name']."</td>
        <td>".$row['donated_at_hospital']."</td>
        <td>".$row['blood_group']."</td>
        <td>".$row['blood_type']."</td>
        <td>".date('d-m-Y', strtotime($row['donated_date']))."</td>
    </tr>";
}
$html .= "</table>";


header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Donation_Report_".date('Ymd_His').".csv");
echo $html;
exit;
?>
