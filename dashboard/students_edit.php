<?php 
	session_start();
	if($_SESSION['status']!="login"){
		header("location:session/index.php?msg=none");
	}
	if($_SESSION['level']!="admin"){ // if account is not admin
		header("location:index.php");
	}
    include '../backend/connection.php';

    $id = $_GET['id']; // backend/class_remove.php?id=$id

    $data = mysqli_query($connection,"SELECT * FROM siswa WHERE nisn = $id");
    $fetchy = $data->fetch_assoc();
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
        <form method="post" action="../backend/student_update.php">
            <div class="form-body">
                <a href="students.php"><button type="button" class="delete">Return</button></a>
                <h3>TAMBAH SISWA</h3>
                <input type="number" name="nisn" id="nisn" value="<?php echo $fetchy['nisn'] ?>" hidden>
                <input type="text" name="nis" id="nis" placeholder="NIS" value="<?php echo $fetchy['nis'] ?>" required>
                <input type="text" name="nama" id="nama" placeholder="Nama Siswa" value="<?php echo $fetchy['nama'] ?>" required>
                <label for="id_kelas">Kelas :</label>
                <?php $hifumi = $fetchy['id_kelas']; ?>
                <select name="id_kelas" id="id_kelas">
                    <?php
                    include("backend/connection.php"); // Connect to database
                    $sql = mysqli_query($connection,"SELECT * FROM kelas"); // Create statement
                    while ($data = mysqli_fetch_array($sql)) {
                        ?>
                    <option value="<?php echo $data['id_kelas'] ?>" <?php echo $hifumi == $data['id_kelas'] ? 'selected="selected"' : '' ?>><?php echo $data['nama_kelas']?></option>
                    <?php } ?>
                </select>
                <input type="text" name="alamat" id="alamat" placeholder="Alamat" value="<?php echo $fetchy['alamat'] ?>" required>
                <input type="text" name="no_tlp" id="no_tlp" placeholder="No. Telepon" value="<?php echo $fetchy['no_tlp'] ?>" required>
                <label for="id_spp">SPP :</label>
                <?php $daisuki = $fetchy['id_spp']; ?>
                <select name="id_spp" id="id_spp">
                    <?php
                    include("backend/connection.php"); // Connect to database
                    $sql = mysqli_query($connection,"SELECT * FROM spp"); // Create statement
                    while ($data = mysqli_fetch_array($sql)) {
                        ?>
                    <option value="<?php echo $data['id_spp'] ?>" <?php echo $daisuki == $data['id_spp'] ? 'selected="selected"' : '' ?>><?php echo $data['tahun'] . " (Rp." . number_format($data['nominal'],2) . ")"?></option>
                    <?php } ?>
                </select>
                <hr>
                <button type="submit" class="add">Submit</button>
            </div>
        </form>
    </body>
</html>