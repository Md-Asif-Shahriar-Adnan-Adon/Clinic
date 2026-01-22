<?php
session_start();
include "clinic.php";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];
    $role     = $_POST['role'];

    if($role == "admin"){

        if($username == "ADON" && $password == "MIM"){
            $_SESSION['username'] = "ADON";
            $_SESSION['role'] = "admin";
            header("Location: adminDashboard.php");
        }
        else{
            echo "<script>alert('Invalid Admin Credentials')</script>";
        }
    }
    else if($role == "patient"){

    $sql = "SELECT * FROM patients WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){

        $row = mysqli_fetch_assoc($result);

        if($password == $row['password']){

            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = "patient";
            header("Location: patientDashboard.php");
        }
        else{
            echo "<script>alert('Wrong Password')</script>";
        }
    }
    else{
        echo "<script>alert('User not found')</script>";
    }
}}


?>
<!DOCTYPE html>
 <html> 
    <head> 
        <title>Login</title> 
    <style>
     body{ 
        background:#f2f2f2; 
        font-family:Arial;
        } 
        
    .box{ 
        width:350px;
        margin:100px auto; 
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
        background:#28a745; 
        color:white; 
        padding:10px; 
        border:none; 
        cursor:pointer; 
        } 
    .register-btn{ 
        background:#007bff; 
        margin-top:10px;
         } 
    </style> 
</head> 
<body> 
    <div class="box">
         <h2>Login</h2>
          <form method="POST"> 
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="admin">Admin</option> 
            <option value="patient">Patient</option> 
        </select> 
        <button name="login">Login</button>
     </form> 
     <a href="registration.php"> <button class="register-btn" type="button">
         New User? Register 
    </button>
     </a> 
</div>
</body> 
</html>
