<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:session/index.php?msg=none");
} else if (!$_SESSION['nisn']) {
    header("location:session/logout.php");
}

require '../backend/connection.php';
$nisn = $_SESSION['nisn'];
$data_siswa = mysqli_query($connection,"SELECT * FROM siswa WHERE nisn=$nisn");
$fetchy = $data_siswa->fetch_assoc();
?>

<!DOCTYPE html>

<html>

<head>
    <title>Le l'achat Sort-Pierre-a-Pied</title>
    <link rel="stylesheet" href="../assets/style.css">
    <link rel="icon" href="../assets/region_specialty_intellectual_centre.png">
    <link rel="stylesheet" href="../assets/font-awesome.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>
    <!-- Navigation Bar -->
    <nav id="navbar">
        <a href="index.php" class="selected">HOME</a>
        <a href="payment.php">PEMBAYARAN</a>
        <a href="session/logout.php">LOGOUT</a>
    </nav>
    <div class="indented">
        <!-- <h1>Pembayaran SPP</h1> -->
        <h1>Welcome,
            <?php echo $fetchy['nama']; ?>.
        </h1>
        <hr>
        <h3>Pembayaran</h3>
        <p>Anda bisa melihat peristiwa pembayaran anda di sini.</p>
    </div>
</body>

</html>