<?php 
	session_start();
	if($_SESSION['status']!="login"){
		header("location:session/index.php?msg=none");
	}
	if($_SESSION['level']!="admin"){ // if account is not admin, return to index
		header("location:index.php");
	}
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
        <!-- Navigation Bar -->
        <nav id="navbar">
            <a href="index.php">HOME</a>
            <a href="payment.php">PEMBAYARAN</a>
            <a href="spp.php">SPP</a>
            <?php
                if($_SESSION['level']=="admin"){
                    echo "
                    <a href='students.php' class='selected'>SISWA</a>
                    <a href='class.php'>KELAS</a>
                    <a href='employee.php'>PETUGAS</a>
                    ";
                }
            ?>
            <a href="session/logout.php">LOGOUT</a>
        </nav>
        <!-- Content -->
        <table id="data-table" class="table-roles">
            <a href="students_insert.php"><button class="add indented">Tambah Siswa</button></a>
            <hr>
            <thead>
                <tr>
                    <th style="width: 2ch">#</th>
                    <th style="width: 2ch">NISN</th>
                    <th style="width: 2ch">NIS</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Alamat</th>
                    <th>No. Telepon</th>
                    <th>Nominal</th>
                    <th style="width: 5ch;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                include("../backend/connection.php"); // Connect to database
                $no = 1; // Ordering number
                $sql = mysqli_query($connection,"SELECT * FROM siswa JOIN kelas on kelas.id_kelas = siswa.id_kelas JOIN spp on spp.id_spp = siswa.id_spp ORDER BY nisn"); // Create statement
                while ($data = mysqli_fetch_array($sql)) {
                    ?>
                    <tr>
                        <td><?php echo $no++ ?></td>
                        <td><?php echo $data['nisn'] ?></td>
                        <td><?php echo $data['nis'] ?></td>
                        <td><?php echo $data['nama'] ?></td>
                        <td><?php echo $data['nama_kelas'] ?></td>
                        <td><?php echo $data['alamat'] ?></td>
                        <td><?php echo $data['no_tlp'] ?></td>
                        <td><?php echo number_format($data['nominal'],2) ?></td>
                        <td class="actions">
                            <a href="students_edit.php?id=<?php echo $data['nisn'] ?>"><button class="edit">Edit</button></a>
                            <a href="../backend/student_remove.php?id=<?php echo $data['nisn'] ?>"><button class="delete">Delete</button></a>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </body>
</html>