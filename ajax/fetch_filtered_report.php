<?php
 include("../db_power.php");     

$donor = $_POST['donor'] ?? '';
$from = $_POST['from'] ?? '';
$to = $_POST['to'] ?? '';
$hospital = $_POST['hospital'] ?? '';

$query = "SELECT d.*, p.name FROM donation_detail d 
JOIN personal_detail p ON d.personal_id = p.id 
WHERE d.status = 'Active'";

if ($donor != '') {
    $query .= " AND d.personal_id = '$donor'";
}
if ($from != '' && $to != '') {
    $query .= " AND d.donated_date BETWEEN '$from' AND '$to'";
}
if ($hospital != '') {
    $query .= " AND d.hospital_name = '$hospital'";
}

$res = mysqli_query($conn, $query);
$output = '';
$sn = 1;

while ($row = mysqli_fetch_assoc($res)) {
    $output .= '
    <tr>
        <td>'.$sn++.'</td>
        <td>'.$row['hospital_name'].'</td>
        <td>'.$row['name'].'</td>
        <td>'.$row['mobile_no'].'</td>
        <td>'.$row['blood_group'].'</td>
        <td>'.$row['donated_at_hospital'].'</td>
        <td>'.$row['donated_date'].'</td>
        <td><img src="img/'.$row['img'].'" width="100" height="100"></td>
    </tr>';
}

echo $output;
?>
