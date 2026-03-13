<?php 
session_start();
include '../config/db.php'; 

// echo $name =  trim($_POST['name']);
if($_SERVER['REQUEST_METHOD'] == 'POST') {

 $name = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
 $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
 $password = mysqli_real_escape_string($conn, trim($_POST['password'] ?? ''));
 $cpassword = mysqli_real_escape_string($conn, trim($_POST['cpassword'] ?? ''));

$error = [];

$old = [];

$_SESSION['old']['name'] = $name;
$_SESSION['old']['email'] = $email;

if(empty($name)){
   $error['nameErr'] = "Name is Required";  
}

if(empty($email)){
   $error['emailErr'] = "Email is Required"; 
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
   $error['emailErr'] = "Invalid Email Format"; 
}

if(empty($password)){
   $error['passwordErr'] = "Password is Required";
}

if(empty($cpassword)){
   $error['cpasswordErr'] = "Confirm Password is Required";
}else if($password !== $cpassword)
{
   $error['cpasswordErr'] = "Password does not Match";
}

if(!empty($error)){
   $_SESSION['error'] = $error;
   header('location: register.php');
   exit();
}


$sql = "INSERT INTO users (name, email, password) VALUES ('$name','$email','$password')";
$result = mysqli_query($conn,$sql);
$_SESSION['success'] = "Registration successful!";
header('location: register.php');
exit();
}



?>


