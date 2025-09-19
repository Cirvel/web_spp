<?php
session_start();

include '../../backend/connection.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($connection,"SELECT * FROM siswa WHERE nisn='$username' AND nis='$password'");
$fetchy = $data->fetch_assoc();

$validation = mysqli_num_rows($data);

if($validation > 0){
	$_SESSION['nisn'] = $fetchy['nisn'];
	$_SESSION['status'] = "login";
	header("location:../index.php");
}else{
	header("location:index.php?msg=failed");
}
?>