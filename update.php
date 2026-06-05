<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Lukas">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <title>ShopsDB - Upraviť Obchod</title>
</head>
<body>
<header>
            <a href="index.php"><img src="images/logo.png" class="logo" alt="logo"></a>
        </span>
        <nav>
            <a href="index.php">Domov</a>
            <a href="shop.php" class="active">Obchody</a>
            <a href="invoice.php">Nezaplatené Faktúry</a>
        </nav>
    </header>

<main class="update">
<?php
    include('connect.php');

    $errorMes = $obchod = $meno = $priezvisko = $email = $tel = $ICO = $DIC = $mesto = $ulica = $dom = ""; 
    //inicializuje premenne na prazdne, pre nasledujucu if(empty($...)) kontrolu

    //READ
    if($_SERVER['REQUEST_METHOD'] == 'GET') { //najprv sa vykona tento block kodu pre zobrazenie dat vo formulari
                                                //kedze ID z shop.php bolo poslane cez metodu GET, kontrolujeme tuto metodu

        if(!isset($_GET['ID'])) { //ak nie je ulozene id, skript sa skonci a uzivatel sa bude nachadzat na shop.php
            header("Location: shop.php");
            exit;
        }
            $id = mysqli_real_escape_string($conn, $_GET['ID']); //$id sa nastavi na 'ID' z shop.php

            $query = mysqli_query($conn, "SELECT * FROM shopstb WHERE ID = $id"); //zoberu sa data s tymto id, teda tento row
            if(mysqli_num_rows($query) == 0) { //ak nie je ani jeden riadok dat, tak sa skript ukonci
                header("Location: shop.php");
                exit;
            }
            $fetch = mysqli_fetch_assoc($query); //spravi sa associative array z dat

            $obchod = $fetch["Obchod"]; 
            $meno = $fetch["Meno"];
            $priezvisko = $fetch["Priezvisko"]; //premenne sa prepisu na data z databazy a nasledne sa vo form vypisu
            $email = $fetch["Email"];
            $tel = $fetch["Tel"];
            $ICO = $fetch["ICO"];
            $DIC = $fetch["DIC"];
            $mesto = $fetch["Mesto"];
            $ulica = $fetch["Ulica"];
            $dom = $fetch["Dom"];
    }
    else {
    //update
        if(isset($_POST['ID'])) { //ked pouzivatel odosle form, vykonaju sa tieto prikazy
            $id = mysqli_real_escape_string($conn, $_POST["ID"]);
            $obchod = mysqli_real_escape_string($conn, $_POST["Obchod"]);
                $meno = mysqli_real_escape_string($conn, $_POST["Meno"]);
                $priezvisko = mysqli_real_escape_string($conn, $_POST["Priezvisko"]); //premenne sa prepisu na hodnoty z form 
                $email = mysqli_real_escape_string($conn, $_POST["Email"]);
                $tel = mysqli_real_escape_string($conn, $_POST["Tel"]);
                $ICO = mysqli_real_escape_string($conn, $_POST["ICO"]);
                $DIC = mysqli_real_escape_string($conn, $_POST["DIC"]);
                $mesto = mysqli_real_escape_string($conn, $_POST["Mesto"]);
                $ulica = mysqli_real_escape_string($conn, $_POST["Ulica"]);
                $dom = mysqli_real_escape_string($conn, $_POST["Dom"]);

            if(
                empty($obchod) ||
                empty($meno) ||
                empty($priezvisko) ||
                empty($email) ||
                empty($tel) || //ak je niektora z premennych prazdna, vypise sa sprava
                empty($ICO) ||
                empty($DIC) ||
                empty($mesto) ||
                empty($ulica) ||
                empty($dom) 
                ) {
                    $errorMes = "Zadaj všetky údaje!";
                }
            else { //ked uzivatel zada vsetky udaje, pomocou mysqli_query UPDATE sa aktualizuju udaje v databaze
                     //a uzivatel bude presmerovany na shop.php
            

                mysqli_query($conn, "UPDATE shopstb SET Obchod = '$obchod', Meno = '$meno', Priezvisko = '$priezvisko', 
                                    Email = '$email', Tel = '$tel', ICO = '$ICO', DIC = '$DIC', Mesto = '$mesto', 
                                    Ulica = '$ulica', Dom = '$dom' WHERE ID = $id"); 
                header("Location: shop.php");
                exit;
            }
        }
    }
    
    ?>
<h1>Upravte vybraný záznam:</h1>
<?php if(!empty($errorMes)) echo "<strong>$errorMes</strong>";?> <!-- vypise sa error message -->

<form method="POST">
    <label for="obchod">Názov obchodu:</label> 
        <input type="text" name="Obchod" value="<?php echo outputCheck($obchod) ?>" id="obchod">

    <label for="meno">Meno:</label> 
        <input type="text" name="Meno" placeholder="Meno" value="<?php echo outputCheck($meno) ?>" id="meno">

    <label for="priezvisko">Priezvisko:</label> 
        <input type="text" name="Priezvisko" placeholder="Priezvisko" value="<?php echo outputCheck($priezvisko) ?>" id="priezvisko">

    <label for="email">Email:</label> 
        <input type="email" name="Email" placeholder="Email" value="<?php echo outputCheck($email) ?>" id="email">

    <label for="tel">Tel. číslo:</label> 
        <input type="text" name="Tel" placeholder="Telefónne číslo" value="<?php echo outputCheck($tel) ?>" id="tel">

    <label for="ico">IČO:</label> 
        <input type="text" name="ICO" placeholder="IČO" value="<?php echo outputCheck($ICO) ?>" id="ico">

    <label for="dic">DIČ:</label> 
        <input type="text" name="DIC" placeholder="DIČ" value="<?php echo outputCheck($DIC) ?>" id="dic">

    <label for="mesto">Mesto:</label> 
        <input type="text" name="Mesto" placeholder="Mesto" value="<?php echo outputCheck($mesto) ?>" id="mesto">

    <label for="ulica">Ulica:</label> 
        <input type="text" name="Ulica" placeholder="Ulica" value="<?php echo outputCheck($ulica) ?>" id="ulica">

    <label for="dom">Číslo domu:</label> 
        <input type="text" name="Dom" placeholder="Číslo domu" value="<?php echo outputCheck($dom) ?>" id="dom">


    <input type="hidden" name="ID" value ="<?php echo outputCheck($id) ?>"> 
    <!-- pomocou tohto id sa spusti skript v predchadzajucej if(isset($_POST['ID'])) podmienke -->
    <input type="submit" value="Uložiť">
    <a href="shop.php" class="button">Zrušiť</a> <!-- link na domovsku stranku -->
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