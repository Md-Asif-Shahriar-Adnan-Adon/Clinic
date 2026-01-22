<?php
include "clinic.php";

$error = "";

if(isset($_POST['register'])){

    $name     = trim($_POST['name']);
    $age      = trim($_POST['age']);
    $address  = trim($_POST['address']);
    $gender   = trim($_POST['gender']);
    $phone    = trim($_POST['phone']);
    $dob      = trim($_POST['dob']);
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = trim($_POST['password']);

    if(
        empty($name) || empty($age) || empty($address) ||
        empty($gender) || empty($phone) || empty($dob) ||
        empty($username) || empty($email) || empty($password)
    ){
        $error = "All fields are required!";
    }
    else{

        $role = 'patient';

        $sql = "INSERT INTO patients
                (name,age,address,gender,phone,dob,username,email,password,role)
                VALUES
                ('$name','$age','$address','$gender','$phone',
                 '$dob','$username','$email','$password','$role')";

        if(mysqli_query($conn,$sql)){
            echo "<script>
            alert('Registration Successful! Now Login');
            window.location='login.php';
            </script>";
        }
        else{
            $error = "Database Error: ".mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Patient Registration</title>
<style>
body{
    font-family:Arial;
    background:#e6f2ff;
}
.form-box{
    width:420px;
    margin:40px auto;
    background:white;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}
input,select{
    width:100%;
    padding:10px;
    margin:8px 0;
}
button{
    width:100%;
    background:#007bff;
    color:white;
    padding:10px;
    border:none;
    font-size:16px;
}
.error{
    color:red;
    text-align:center;
}
</style>
</head>

<body>

<div class="form-box">
<h2>Patient Registration</h2>

<?php if($error!=""){ ?>
<p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST" >

<input type="text" name="name" placeholder="Full Name" required>

<input type="number" name="age" placeholder="Age" required>

<input type="text" name="address" placeholder="Address" required>

<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>

<input type="text" name="phone" placeholder="Phone" required>

<input type="date" name="dob" required>

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>
</div>

</body>
</html>
