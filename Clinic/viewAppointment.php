<?php
session_start();
include "clinic.php";

if(!isset($_SESSION['username']) || $_SESSION['role']!="patient"){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];

$appointments_sql = "SELECT * FROM appointments WHERE username='$username' ORDER BY id DESC";
$appointments_result = mysqli_query($conn, $appointments_sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>All Appointments</title>
<style>
body{
    font-family:Arial;
    background:#f4f7fa;
}
.container{
    width:90%;
    margin:30px auto;
}
.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 8px gray;
}
h2{
    color:#007bff;
    text-align:center;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:15px;
}
th,td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}
.back{
    display:inline-block;
    margin:10px 0;
    padding:10px 15px;
    background:#17a2b8;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
.status-booked{
    color:green;
    font-weight:bold;
}
.status-cancelled{
    color:red;
    font-weight:bold;
}
.status-completed{
    color:orange;
    font-weight:bold;
}
</style>
</head>
<body>

<div class="container">
<h2>All Your Appointments</h2>

<a class="back" href="patientDashboard.php">Back to Dashboard</a>

<div class="card">
<table>
<tr>
<th>Doctor Name</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
</tr>

<?php
if(mysqli_num_rows($appointments_result) > 0){
    while($row = mysqli_fetch_assoc($appointments_result)){
        $status_class = '';
        if($row['status']=='Booked') $status_class='status-booked';
        elseif($row['status']=='Cancelled') $status_class='status-cancelled';
        elseif($row['status']=='Completed') $status_class='status-completed';

        echo "<tr>
        <td>".$row['doctor_name']."</td>
        <td>".$row['date']."</td>
        <td>".$row['time']."</td>
        <td class='".$status_class."'>".$row['status']."</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='4'>No appointments found</td></tr>";
}
?>

</table>
</div>
</div>

</body>
</html>
