<?php 
	session_start();
	if($_SESSION['status']!="login"){
		header("location:session/index.php?msg=none");
	}
	if($_SESSION['level']!="admin"){ // if account is not admin
		header("location:index.php");
	}
    include '../backend/connection.php';
?>

<!DOCTYPE html>

<html>
    <head>
        <title>Le l'achat Sort-Pierre-a-Pied</title>
        <link rel="stylesheet" href="../assets/style.css">
        <link rel="icon" href="../assets/region_specialty_intellectual_centre.png">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <!-- Content -->
        <form method="post" action="../backend/student_add.php">
            <div class="form-body">
                <a href="students.php"><button type="button" class="delete">Return</button></a>
                <h3>TAMBAH SISWA</h3>
                <input type="text" name="nis" id="nis" placeholder="NIS" required>
                <input type="text" name="nama_siswa" id="nama_siswa" placeholder="Nama Siswa" required>
                <label for="id_kelas">Kelas :</label>
                <select name="id_kelas" id="id_kelas">
                    <?php
                    include("backend/connection.php"); // Connect to database
                    $sql = mysqli_query($connection,"SELECT * FROM kelas"); // Create statement
                    while ($data = mysqli_fetch_array($sql)) {
                        ?>
                    <option value="<?php echo $data['id_kelas'] ?>"><?php echo $data['nama_kelas']?></option>
                    <?php } ?>
                </select>
                <input type="text" name="alamat" id="alamat" placeholder="Alamat" required>
                <input type="text" name="no_tlp" id="no_tlp" placeholder="No. Telepon" required>
                <!-- <input type="number" name="id_spp" id="id_spp" placeholder="Id SPP"> -->
                <label for="id_spp">SPP :</label>
                <select name="id_spp" id="id_spp">
                    <?php
                    include("backend/connection.php"); // Connect to database
                    $sql = mysqli_query($connection,"SELECT * FROM spp"); // Create statement
                    while ($data = mysqli_fetch_array($sql)) {
                        ?>
                    <option value="<?php echo $data['id_spp'] ?>"><?php echo $data['tahun'] . " (Rp." . number_format($data['nominal'],2) . ")"?></option>
                    <?php } ?>
                </select>
                <hr>
                <button type="submit" class="add">Submit</button>
            </div>
        </form>
    </body>
</html>