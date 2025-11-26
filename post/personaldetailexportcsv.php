<?php

include("../db_power.php");

$query = mysqli_query($conn,"SELECT * FROM personal_detail WHERE status = 'Active'");


header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=Donor Detail_'.date('Y-m-d').'.csv');

$output = fopen("php://output", "w");


fputcsv($output, ['Name', 'Mobile No.', 'Address', 'Member ID', 'Aadhar Card No.', 'Image Name', 'Blood Group', 'Date of Birth']);


while($row = mysqli_fetch_array($query, MYSQLI_ASSOC)) {

    fputcsv($output, [
        $row['name'],
        $row['mobile_no'],
        $row['address'],
        $row['member_id'],
        $row['aadharno'],
        $row['image'],
        $row['bloodgroup'],
        date('d-m-Y', strtotime($row['dob'])),
        
        
       
    ]);
}

fclose($output);

exit;
?>
