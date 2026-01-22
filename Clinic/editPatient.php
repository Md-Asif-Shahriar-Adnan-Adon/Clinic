<?php
session_start();
include "clinic.php";

if(!isset($_SESSION['username']) || $_SESSION['role']!="admin"){
    header("Location: login.php");
    exit;
}

if(!isset($_GET['id'])){
    echo "Invalid patient ID";
    exit;
}

$patient_id = $_GET['id'];
$error = "";
$success = "";

$patient_sql = "SELECT * FROM patients WHERE id='$patient_id'";
$patient_result = mysqli_query($conn, $patient_sql);
$patient = mysqli_fetch_assoc($patient_result);

if(isset($_POST['update'])){
    $name     = $_POST['name'];
    $age      = $_POST['age'];
    $address  = $_POST['address'];
    $gender   = $_POST['gender'];
    $phone    = $_POST['phone'];
    $dob      = $_POST['dob'];
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

  

    $update_sql = "UPDATE patients SET
        name='$name',
        age='$age',
        address='$address',
        gender='$gender',
        phone='$phone',
        dob='$dob',
        username='$username',
        email='$email',
        password='$password'
        WHERE id='$patient_id'";

    if(mysqli_query($conn, $update_sql)){
        $success = "Patient updated successfully!";
        $patient = mysqli_fetch_assoc(mysqli_query($conn, $patient_sql));
    } else {
        $error = "Database Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Patient</title>
<style>
body{font-family:Arial;background:#f4f7fa;}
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
    margin:8px 0;
}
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
<h2>Edit Patient</h2>

<?php if($error!=""){ ?>
<p class="error">
<?php echo $error; ?>
</p>
<?php } ?>


<?php if($success!=""){ ?>
<p class="success">
<?php echo $success; ?>
</p>
<?php } ?>

<form method="POST">
<input type="text" name="name" placeholder="Full Name"
 value="<?php echo $patient['name']; ?>" required>
<input type="number" name="age" placeholder="Age" 
value="<?php echo $patient['age']; ?>" required>
<input type="text" name="address" placeholder="Address"
 value="<?php echo $patient['address']; ?>" required>

<select name="gender" required>
    <option value="">Select Gender</option>
    <option value="Male" <?php if($patient['gender']=='Male') 
        echo 'selected'; ?>>Male</option>
    <option value="Female" <?php if($patient['gender']=='Female')
         echo 'selected'; ?>>Female</option>
    <option value="Other" <?php if($patient['gender']=='Other')
         echo 'selected'; ?>>Other</option>
</select>

<input type="text" name="phone" placeholder="Phone" value="<?php echo $patient['phone']; ?>" required>
<input type="date" name="dob" value="<?php echo $patient['dob']; ?>" required>
<input type="text" name="username" placeholder="Username" value="<?php echo $patient['username']; ?>" required>
<input type="email" name="email" placeholder="Email" value="<?php echo $patient['email']; ?>" required>
<input type="password" name="password" placeholder="Password (leave empty to keep current)">

<button name="update">Update Patient</button>
</form>

<a class="back" href="adminDashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
