<?php
session_start();
include "clinic.php";

// Only patients can access
if($_SESSION['role']!="patient"){
    header("Location: login.php");
    exit;
}

// Fetch all doctors from the doctors table
$doc_result = mysqli_query($conn, "SELECT * FROM doctors ORDER BY id ASC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Find Doctor</title>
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
.nav{
    text-align:center;
    margin:15px;
}
.nav a{
    background:#28a745;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
    margin:5px;
}
.table{
    width:90%;
    margin:auto;
    background:white;
    padding:15px;
    border-radius:10px;
}
table{
    width:100%;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:center;
}
.btn{
    padding:5px 10px;
    color:white;
    text-decoration:none;border-radius:4px;
}
.view{
    background:#17a2b8;
}
.select{
    background:#ffc107;
    color:black;
    }
</style>
</head>

<body>

<div class="header">
<h2>Doctor Appointment System</h2>
</div>

<div class="nav">
<a href="patientDashboard.php">Portal</a>
<a href="viewAppointment.php">Appointments</a>
<a href="logOut.php">Logout</a>
</div>

<div class="table">
<table>
<tr>
<th>Name</th>
<th>Department</th>
<th>Time</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
while($doctor = mysqli_fetch_assoc($doc_result)){
?>
<tr>
<td><?php echo $doctor['name']; ?></td>
<td><?php echo $doctor['department']; ?></td>
<td><?php echo $doctor['available_time']; ?></td>
<td><?php echo $doctor['status']; ?></td>
<td>
<a class="btn select" href="book.php?id=<?php echo $doctor['id']; ?>">Select</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</body>
</html>
