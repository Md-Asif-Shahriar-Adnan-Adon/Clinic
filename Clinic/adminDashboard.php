<?php
session_start();
include "clinic.php";


if(!isset($_SESSION['username']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit;
}

$patients_sql = "SELECT * FROM patients ORDER BY id ASC";
$patients_result = mysqli_query($conn, $patients_sql);

if(isset($_GET['delete_id'])){
    $delete_id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM patients WHERE id='$delete_id'");
    header("Location: adminDashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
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
    width:95%;
    margin:20px auto;
}
h2{color:#007bff;}
table{
    width:100%;
    border-collapse:collapse;
    background:white;
    box-shadow:0 0 8px gray;
}
th, td{
    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:center;
}
button{
    padding:5px 10px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    color:white;
}
.edit{
    background:#28a745;
}
.delete{
    background:#dc3545;
}
.add-patient{
    display:inline-block;
    margin:15px 0;
    padding:10px 15px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>

<body>

<div class="header">
<h1>Admin Dashboard</h1>
<p>Welcome, <?php echo $_SESSION['username']; ?> </p>
</div>

<div class="container">

<a class="add-patient" href="registration.php">Add New Patient</a>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Address</th>
<th>Gender</th>
<th>Phone</th>
<th>DOB</th>
<th>Username</th>
<th>Email</th>
<th>Actions</th>
</tr>

<?php
while($patient = mysqli_fetch_assoc($patients_result)){
    echo "<tr>
    <td>".$patient['id']."</td>
    <td>".$patient['name']."</td>
    <td>".$patient['age']."</td>
    <td>".$patient['address']."</td>
    <td>".$patient['gender']."</td>
    <td>".$patient['phone']."</td>
    <td>".$patient['dob']."</td>
    <td>".$patient['username']."</td>
    <td>".$patient['email']."</td>
    <td>
        <a href='editPatient.php?id=".$patient['id']."'><button class='edit'>Edit</button></a>
        <a href='adminDashboard.php?delete_id=".$patient['id']."' onclick='return confirm(\"Are you sure you want to delete this patient?\")'>
        <button class='delete'>Delete</button></a>
    </td>
    </tr>";
}
?>

</table>

</div>

</body>
</html>
