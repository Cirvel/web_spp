<?php 
	session_start();
	if($_SESSION['status']!="login"){
		header("location:session/index.php?msg=none");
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
        <!-- Content -->
        <form method="post" action="../backend/spp_add.php">
            <div class="form-body">
                <a href="spp.php"><button type="button" class="delete">Return</button></a>
                <h3>TAMBAH SPP</h3>
                <input type="number" name="tahun" id="tahun" placeholder="Tahun" required>
                <input type="number" name="nominal" id="nominal" placeholder="Nominal (Rupiah)" required>
                <hr>
                <button type="submit" class="add">Submit</button>
            </div>
        </form>
    </body>
</html>