<!DOCTYPE html>

<html>
    <head>
        <Title>Le l'achat Sort-Pierre-a-Pied</Title>
        <link rel="stylesheet" href="../../assets/style.css">
        <link rel="icon" href="../../assets/region_specialty_intellectual_centre.png">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body>
        <form method="post" action="validate.php" class="login">
            <a href="../../dashboard/session">
                <button class="expressive" type="button">Petugas</button>
            </a>
            <h2>
                <img src="../../assets/bos_france_unhappy.png" alt="">
                LOGIN
            </h2>
            <?php
            if(isset($_GET['msg'])){ // Validation message
                if($_GET['msg'] == "failed"){
                    echo "<p>Invalid username or password</p>";
                }else if($_GET['msg'] == "disconnected"){
                    echo "<p>Successfully disconnected</p>";
                }else if($_GET['msg'] == "none"){
                    echo "<p>Please login to enter website</p>";
                }
            }
            ?>
            <table>
                <input type="text" name="username" id="username" placeholder="NISN" required>
                <br>
                <input type="password" name="password" id="password" placeholder="NIS" required>
            </table>
            <hr>
            <button class="expressive" type="submit">Submit</button>
        </form>
    </body>
</html>