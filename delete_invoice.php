<?php
    include('connect.php');

    if(isset($_GET['ID'])) { // ak sa id uspesne ziska, vykona sa tento block kodu
        $id = mysqli_real_escape_string($conn, $_GET['ID']); //id sa zapise do premennej $id
        $select = mysqli_query($conn, "SELECT ID FROM invoicestb WHERE ID = $id");

        if(mysqli_num_rows($select) == 0) { //ak v $select nie su data, skript sa skonci
            header("Location: invoice.php");
            exit;
        }
        mysqli_query($conn, "DELETE FROM invoicestb WHERE ID = $id"); //pomocou mysqli_query DELETE sa vymaze row s tymto id
    }
    header("Location: invoice.php"); // ak sa id uspesne neziska, pouzivatel je presunuty na invoice.php
    exit;
?> 