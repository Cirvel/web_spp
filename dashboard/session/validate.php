<?php
session_start();

include '../../backend/connection.php';

$username = $_POST['username'];
$password = $_POST['password'];

$data = mysqli_query($connection,"SELECT * FROM petugas WHERE username='$username' AND password='$password'");
$fetchy = $data->fetch_assoc();

$validation = mysqli_num_rows($data);

if($validation > 0){
	if ($fetchy["level"] == "admin"){ // Level Admin
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "admin";
	}elseif ($fetchy["level"] == "petugas"){ // Level Petugas
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "petugas";
	}else { // Level Siswa
		$_SESSION['username'] = $username;
		$_SESSION['level'] = "siswa";
	}
	$_SESSION['id'] = $fetchy['id_petugas'];
	$_SESSION['name'] = $fetchy['nama_petugas'];
	$_SESSION['status'] = "login";
	header("location:../index.php");
}else{
	header("location:index.php?msg=failed");
}
?>