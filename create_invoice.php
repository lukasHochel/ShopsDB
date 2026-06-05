<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Lukas">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <title>ShopsDB - Pridať Faktúru</title>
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
<main class="create">
<?php
include('connect.php');

$obchod = $cislo = $suma = $datum = $poznamka = "";
$errorMes = ""; //inicializuje premenne na prazdne, pre nasledujucu if(empty($...)) kontrolu

if(isset($_POST['Sent'])) { //Ked sa formular odosle, nastavia sa hodnoty
    $obchod = mysqli_real_escape_string($conn, $_POST["Obchod"]); //mysqli_real_escape_string zabranuje SQL injections
    $cislo = mysqli_real_escape_string($conn, $_POST["CisloFaktury"]);
    $suma = mysqli_real_escape_string($conn, $_POST["Suma"]);
    $datum = mysqli_real_escape_string($conn, $_POST["DatumSplatnosti"]);
    $poznamka = mysqli_real_escape_string($conn, $_POST["Poznamka"]);

    if(empty($obchod) || empty($cislo) || empty($suma) || empty($datum)) {
        $errorMes = "Zadaj všetky povinné údaje!"; //Ak je niektory z udajov nezadany, vypise sa tato sprava
    }
    else {
        //ak su vsetky udaje zadane, pomocou mysqli_query INSERT sa vlozia udaje do databazy
        // a nasledne sa presunie uzivatel na shop.php a skript skonci

        mysqli_query($conn, "INSERT INTO invoicestb (Obchod, CisloFaktury, Suma, DatumSplatnosti, Poznamka)
        VALUES ('$obchod','$cislo','$suma','$datum','$poznamka')");

        header("Location: invoice.php");
        exit;
    }
}
?>

<h1>Zadajte hodnoty pre novú faktúru:</h1>
<?php if(!empty($errorMes)) echo "<strong>$errorMes</strong>";?> <!--sprava, ak nie su vsetky udaje zadane -->

<form method="POST"> <!-- metoda post, pre ochranu dat -->
    <label for="obchod">Obchod:</label> 
    <input type="text" name="Obchod" placeholder="Názov Obchodu" value="<?php echo outputCheck($obchod) ?>" id="obchod"> 
  <!-- Vdaka echo OutputCheck($...) zostanu hodnoty v poliach, aj ked uzivatel nezada vsetky udaje na prvy pokus-->
    <label for="cislo">Číslo faktúry:</label> 
    <input type="text" name="CisloFaktury" placeholder="Číslo faktúry" value="<?php echo outputCheck($cislo) ?>" id="cislo">

    <label for="suma">Suma (€):</label> 
    <input type="number" name="Suma" placeholder="Suma" value="<?php echo outputCheck($suma) ?>" id="suma">

    <label for="datum">Dátum splatnosti:</label> 
    <input type="date" name="DatumSplatnosti" value="<?php echo outputCheck($datum) ?>" id="datum">

    <label for="poznamka">Poznámka:</label> 
    <input type="text" name="Poznamka" placeholder="Voliteľná poznámka" value="<?php echo outputCheck($poznamka) ?>" id="poznamka">

    <input type="hidden" name="Sent"> <!-- ked sa form posle, vdaka name="Sent" skript vie, ze form bol odoslany -->
    <input type="submit" value="Uložiť"> 
    <a href="invoice.php" class ="button">Zrušiť</a> <!-- link na domovsku stranku -->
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