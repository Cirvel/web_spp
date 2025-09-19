<?php 
	session_start();
	if($_SESSION['status']!="login"){
		header("location:session/index.php?msg=none");
	}
    include '../backend/connection.php';

    $id = $_GET['id']; // backend/class_remove.php?id=$id

    $data = mysqli_query($connection,"SELECT * FROM spp WHERE id_spp = $id");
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
        <form method="post" action="backend/spp_update.php">
            <div class="form-body">
                <a href="spp.php"><button type="button" class="delete">Return</button></a>
                <h3>TAMBAH SPP</h3>
                <input type="number" name="id" id="id" value="<?php echo $fetchy['id_spp'] ?>" hidden>
                <input type="number" name="tahun" id="tahun" placeholder="Tahun" value="<?php echo $fetchy['tahun'] ?>" required>
                <input type="number" name="nominal" id="nominal" placeholder="Nominal" value="<?php echo $fetchy['nominal'] ?>" required>
                <hr>
                <button type="submit" class="add">Submit</button>
            </div>
        </form>
    </body>
</html>