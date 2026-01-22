<?php
session_start();
include "clinic.php";

if(!isset($_SESSION['username']) || $_SESSION['role']!="patient"){
    header("Location: login.php");
    exit;
}

$username = $_SESSION['username'];
$error = "";
$success = "";

$patient_sql = "SELECT * FROM patients WHERE username='$username'";
$patient_result = mysqli_query($conn, $patient_sql);
$patient = mysqli_fetch_assoc($patient_result);

if(isset($_POST['update'])){

    $name     = trim($_POST['name']);
    $age      = trim($_POST['age']);
    $address  = trim($_POST['address']);
    $gender   = trim($_POST['gender']);
    $phone    = trim($_POST['phone']);
    $dob      = trim($_POST['dob']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(empty($name) || empty($age) || empty($address) || empty($gender) ||
       empty($phone) || empty($dob) || empty($email)){
        $error = "All fields except password are required!";
    } else {
        if(!empty($password)){
            $password = password;
        } else {
            $password = $patient['password']; 
        }

    $update_sql = "UPDATE patients SET
            name='$name',
            age='$age',
            address='$address',
            gender='$gender',
            phone='$phone',
            dob='$dob',
            email='$email',
            password='$password'
            WHERE username='$username'";

        if(mysqli_query($conn, $update_sql)){
            $success = " Profile updated successfully!";
            $patient = mysqli_fetch_assoc(mysqli_query($conn, $patient_sql));
        } else {
            $error = "Database Error: ".mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Profile</title>
<style>
body{
    font-family:Arial;
    background:#f4f7fa;
}
.container{
    width:450px;
    margin:50px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}
h2{
    text-align:center;
    color:#007bff;
}
input, select{
    width:100%;
    padding:10px;
    margin:8px 0;}
button{
    width:100%;
    padding:10px;
    background:#28a745;
    color:white;
    border:none;
    cursor:pointer;
    font-size:16px;
}
.error{
    color:red;
    text-align:center;
    margin-bottom:10px;
}
.success{
    color:green;
    text-align:center;
    margin-bottom:10px;
}
.back{
    display:inline-block;
    margin-top:10px;
    padding:8px 15px;
    background:#17a2b8;
    color:white;
    text-decoration:none;
    border-radius:5px;
    text-align:center;
}
</style>
</head>
<body>

<div class="container">
<h2>Edit Profile</h2>

<?php if($error!=""){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<?php if($success!=""){ ?>
<p class="success"><?php echo $success; ?></p>
<?php } ?>

<form method="POST">
<input type="text" name="name" placeholder="Full Name" value="<?php echo $patient['name']; ?>" required>

<input type="number" name="age" placeholder="Age" value="<?php echo $patient['age']; ?>" required>

<input type="text" name="address" placeholder="Address" value="<?php echo $patient['address']; ?>" required>

<select name="gender" required>
    <option value="">Select Gender</option>
    <option value="Male" <?php if($patient['gender']=='Male') echo 'selected'; ?>>Male</option>
    <option value="Female" <?php if($patient['gender']=='Female') echo 'selected'; ?>>Female</option>
    <option value="Other" <?php if($patient['gender']=='Other') echo 'selected'; ?>>Other</option>
</select>

<input type="text" name="phone" placeholder="Phone" value="<?php echo $patient['phone']; ?>" required>

<input type="date" name="dob" value="<?php echo $patient['dob']; ?>" required>

<input type="email" name="email" placeholder="Email" value="<?php echo $patient['email']; ?>" required>

<input type="password" name="password" placeholder="Password (leave empty to keep current)">

<button name="update">Update Profile</button>
</form>

<a class="back" href="patientDashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
