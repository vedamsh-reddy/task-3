<?php

$conn = mysqli_connect("localhost","root","","student_db");

$username = $_POST['username'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

header("Location: dashboard.php");

}
else{

echo "<script>
alert('Invalid Username or Password');
window.location='login.php';
</script>";

}

?>