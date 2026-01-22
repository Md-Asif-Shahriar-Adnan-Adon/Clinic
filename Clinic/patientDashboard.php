<?php
session_start();
include "clinic.php";

if(!isset($_SESSION['username']) || $_SESSION['role']!="patient"){
    header("Location: login.php");
}

$username = $_SESSION['username'];

$patient_sql = "SELECT * FROM patients WHERE username='$username'";
$patient_result = mysqli_query($conn,$patient_sql);
$patient = mysqli_fetch_assoc($patient_result);

$appointment_sql = "SELECT * FROM appointments 
                    WHERE username='$username' 
                    ORDER BY id DESC LIMIT 1";
$appointment_result = mysqli_query($conn, $appointment_sql);
$appointment = mysqli_fetch_assoc($appointment_result);
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Portal</title>
<style>
body{
    font-family:Arial;
    background:#f4f7fa;
}
.header{
    background:#007bff;
    color:white;
    padding:15px;
    text-align:center;
}
.container{
    width:90%;
    margin:30px auto;
    display:flex;
}
.left{
    width:60%;
    padding:20px;
}
.right{
    width:40%;
    padding:20px;
}
.card{
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 8px gray;
}
.buttons a{
    display:inline-block;
    padding:10px 15px;
    background:#28a745;
    color:white;
    text-decoration:none;
    border-radius:5px;
    margin:5px;
}
.logout{
    background:#dc3545;
}
</style>
</head>

<body>

<div class="header">
    <h1>Patient Portal</h1>
</div>

<div class="container">

<!-- LEFT PANEL -->
<div class="left">
<div class="card">

<h2>Doctor Appointment</h2>
<h3>Welcome, <?php echo $patient['name']; ?> 👋</h3>

<p><b>Email:</b> <?php echo $patient['email']; ?></p>
<p><b>Phone:</b> <?php echo $patient['phone']; ?></p>
<p><b>Gender:</b> <?php echo $patient['gender']; ?></p>
<p><b>DOB:</b> <?php echo $patient['dob']; ?></p>
<p><b>Address:</b> <?php echo $patient['address']; ?></p>

<div class="buttons">
<a href="findDoctorDashboard.php">Find Doctor</a>
<a href="editProfile.php">Edit Profile</a>
<a class="logout" href="logOut.php">Logout</a>
</div>

</div>
</div>

<!-- RIGHT PANEL -->
<div class="right">
<div class="card">

<h3>Your Latest Appointment</h3>

<?php if($appointment){ ?>
<p><b>Doctor:</b> <?php echo $appointment['doctor_name']; ?></p>
<p><b>Date:</b> <?php echo $appointment['date']; ?></p>
<p><b>Time:</b> <?php echo $appointment['time']; ?></p>
<p><b>Status:</b> <?php echo $appointment['status']; ?></p>

<a href="viewAppointment.php">
<button style="padding:8px;width:100%;margin-top:10px;">
Show All Appointments
</button>
</a>

<?php } else { ?>

<p>No appointment found</p>
<a href="findDoctorDashboard.php">
<button style="padding:8px;width:100%;margin-top:10px;">
Book Appointment
</button>
</a>

<?php } ?>

</div>
</div>

</div>

</body>
</html>
