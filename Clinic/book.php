<?php
session_start();
include "clinic.php";

if($_SESSION['role']!="patient"){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    echo "Invalid doctor selected.";
    exit;
}

$doctor_id = $_GET['id'];
$username  = $_SESSION['username'];

$doc_query = mysqli_query($conn, "SELECT * FROM doctors WHERE id='$doctor_id'");
if(mysqli_num_rows($doc_query)==0){
    echo "Doctor not found!";
    exit;
}

$doctor = mysqli_fetch_assoc($doc_query);

if($doctor['status']=='Booked'){

    echo "Sorry! This doctor is already booked."; 
    header("Location: findDoctorDashboard.php");
    exit;
}

$insert = mysqli_query($conn, "INSERT INTO appointments 
(username, doctor_name, date, time, status) 
VALUES 
('$username','".$doctor['name']."', CURDATE(), '".$doctor['available_time']."', 'Booked')");

mysqli_query($conn, "UPDATE doctors SET status='Booked' WHERE id='$doctor_id'");

?>

<!DOCTYPE html>
<html>
<head>
<title>Appointment Confirmed</title>
<style>
body{
    font-family:Arial;
    background:#f4f7fa;
}
.container{
    width:400px;
    margin:100px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
    text-align:center;
}
h2{
    color:#28a745;
}
p{
    font-size:16px;
    margin:10px 0;
}
a{
    display:inline-block;
    margin-top:15px;
    padding:10px 15px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>
<body>

<div class="container">
<h2>Appointment Confirmed </h2>
<p>You have successfully booked an appointment with:</p>
<p><b><?php echo $doctor['name']; ?></b></p>
<p>Department: <?php echo $doctor['department']; ?></p>
<p>Time: <?php echo $doctor['available_time']; ?></p>
<p>Status: Booked</p>

<a href="patientDashboard.php">Go to Dashboard</a>
<a href="findDoctorDashboard.php">Book Another</a>
</div>

</body>
</html>
