<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Lukas">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <title>ShopsDB - Upraviť Faktúry</title>
</head>
<body>
<header>
            <a href="index.php"><img src="images/logo.png" class="logo" alt="logo"></a>
        </span>
        <nav>
            <a href="index.php">Domov</a>
            <a href="shop.php">Obchody</a>
            <a href="invoice.php" class="active">Nezaplatené Faktúry</a>
        </nav>
    </header>
<main class="update">
<?php
    include('connect.php');
    $errorMes = $obchod = $cislo = $suma = $datum = $poznamka = "";
    //inicializuje premenne na prazdne, pre nasledujucu if(empty($...)) kontrolu

    if($_SERVER['REQUEST_METHOD'] == 'GET') { //najprv sa vykona tento block kodu pre zobrazenie dat vo formulari
                                                //kedze ID z shop.php bolo poslane cez metodu GET, kontrolujeme tuto metodu
        if(!isset($_GET['ID'])) {  //ak nie je ulozene id, skript sa skonci a uzivatel sa bude nachadzat na shop.php
            header("Location: invoice.php"); 
            exit; 
    }
        $id = mysqli_real_escape_string($conn, $_GET['ID']); //$id sa nastavi na 'ID' z shop.php

        $query = mysqli_query($conn, "SELECT * FROM invoicestb WHERE ID = $id"); //zoberu sa data s tymto id, teda tento row
        if(mysqli_num_rows($query) == 0) {   //ak nie je ani jeden riadok dat, tak sa skript ukonci
            header("Location: invoice.php"); 
            exit; 
        }
        $fetch = mysqli_fetch_assoc($query); //spravi sa associative array z dat

        $obchod = $fetch["Obchod"];
        $cislo = $fetch["CisloFaktury"]; //premenne sa prepisu na data z databazy a nasledne sa vo form vypisu
        $suma = $fetch["Suma"];
        $datum = $fetch["DatumSplatnosti"];
        $poznamka = $fetch["Poznamka"];
    }
    else {
        //update
        if(isset($_POST['ID'])) { //ked pouzivatel odosle form, vykonaju sa tieto prikazy
            $id = mysqli_real_escape_string($conn, $_POST["ID"]);
            $obchod = mysqli_real_escape_string($conn, $_POST["Obchod"]);
            $cislo = mysqli_real_escape_string($conn, $_POST["CisloFaktury"]);   //premenne sa prepisu na hodnoty z form 
            $suma = mysqli_real_escape_string($conn, $_POST["Suma"]);
            $datum = mysqli_real_escape_string($conn, $_POST["DatumSplatnosti"]);
            $poznamka = mysqli_real_escape_string($conn, $_POST["Poznamka"]);

            if(empty($obchod) || empty($cislo) || empty($suma) || empty($datum)) { //ak je niektora z premennych prazdna, vypise sa sprava
                $errorMes = "Zadaj všetky údaje!";
            }
            else { //ked uzivatel zada vsetky udaje, pomocou mysqli_query UPDATE sa aktualizuju udaje v databaze
                     //a uzivatel bude presmerovany na shop.php
                mysqli_query($conn, "UPDATE invoicestb SET Obchod = '$obchod', CisloFaktury = '$cislo', Suma = '$suma', 
                                    DatumSplatnosti = '$datum', Poznamka = '$poznamka' WHERE ID = $id"); 
                header("Location: invoice.php");
                exit;
            }
        }
    }
?>

<h1>Upravte faktúru:</h1>
<?php if(!empty($errorMes)) echo "<strong>$errorMes</strong>";?> <!-- vypise sa error message -->

<form method="POST">
    <label for="obchod">Obchod:</label> 
    <input type="text" name="Obchod" value="<?php echo outputCheck($obchod) ?>" id="obchod">

    <label for="cislo">Číslo faktúry:</label> 
    <input type="text" name="CisloFaktury" value="<?php echo outputCheck($cislo) ?>" id="cislo">

    <label for="suma">Suma (€):</label> 
    <input type="number" step="0.01" name="Suma" value="<?php echo outputCheck($suma) ?>" id="suma">

    <label for="datum">Dátum splatnosti:</label> 
    <input type="date" name="DatumSplatnosti" value="<?php echo outputCheck($datum) ?>" id="datum">

    <label for="poznamka">Poznámka:</label> 
    <input type="text" name="Poznamka" value="<?php echo outputCheck($poznamka) ?>" id="poznamka">

    <input type="hidden" name="ID" value ="<?php echo outputCheck($id) ?>"> 
    <!-- pomocou tohto id sa spusti skript v predchadzajucej if(isset($_POST['ID'])) podmienke -->
    <input type="submit" value="Uložiť">
    <a href="invoice.php" class="button">Zrušiť</a> <!-- link na domovsku stranku -->
</form>
</main>
<footer>
    <a href="index.php"><h3>ShopsDB&trade;</h3></a>

    <nav>
        <a href="index.php">Domov</a>
        <a href="shop.php">Obchody</a>
        <a href="invoice.php">Nezaplatené faktúry</a>
        </nav>
</footer>
</body>
</html>