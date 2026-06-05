<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Lukas">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <title>ShopsDB - Pridať Obchod</title>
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

<main class="create">

<?php
    include('connect.php');

    $obchod = $meno = $priezvisko = $email = $tel = $ICO = $DIC = $mesto = $ulica = $dom = "";
    $errorMes = ""; //inicializuje premenne na prazdne, pre nasledujucu if(empty($...)) kontrolu

    if(isset($_POST['Sent'])) { //Ked sa formular odosle, nastavia sa hodnoty
        $obchod = mysqli_real_escape_string($conn, $_POST["Obchod"]); //mysqli_real_escape_string zabranuje SQL injections
            $meno = mysqli_real_escape_string($conn, $_POST["Meno"]);
            $priezvisko = mysqli_real_escape_string($conn, $_POST["Priezvisko"]);
            $email = mysqli_real_escape_string($conn, $_POST["Email"]);
            $tel = mysqli_real_escape_string($conn, $_POST["Tel"]);
            $ICO = mysqli_real_escape_string($conn, $_POST["ICO"]);
            $DIC = mysqli_real_escape_string($conn, $_POST["DIC"]);
            $mesto = mysqli_real_escape_string($conn, $_POST["Mesto"]);
            $ulica = mysqli_real_escape_string($conn, $_POST["Ulica"]);
            $dom = mysqli_real_escape_string($conn, $_POST["Dom"]);

        if(
            empty($_POST['Obchod']) ||
            empty($_POST['Meno']) ||
            empty($_POST['Priezvisko']) ||
            empty($_POST['Email']) ||
            empty($_POST['Tel']) ||
            empty($_POST['ICO']) ||
            empty($_POST['DIC']) ||
            empty($_POST['Mesto']) ||
            empty($_POST['Ulica']) ||
            empty($_POST['Dom']) 
            ) {
                $errorMes = "Zadaj všetky údaje!"; //Ak je niektory z udajov nezadany, vypise sa tato sprava
            }
        else {
        //ak su vsetky udaje zadane, pomocou mysqli_query INSERT sa vlozia udaje do databazy
        // a nasledne sa presunie uzivatel na shop.php a skript skonci

            mysqli_query($conn, "INSERT INTO shopstb (Obchod, Meno, Priezvisko, Email, Tel, ICO, DIC, Mesto, Ulica, Dom)
            VALUES ('$obchod','$meno','$priezvisko','$email','$tel','$ICO','$DIC','$mesto','$ulica','$dom')");

            header("Location: shop.php");
            exit;
        }
    }
    ?>
<h1>Zadajte hodnoty pre nový záznam:</h1>
<?php if(!empty($errorMes)) echo "<strong>$errorMes</strong>";?> <!--sprava, ak nie su vsetky udaje zadane -->

<form method="POST"> <!-- metoda post, pre ochranu dat -->
    <label for="obchod">Názov obchodu:</label> 
        <input type="text" name="Obchod" placeholder= "Názov Obchodu" value="<?php echo outputCheck($obchod) ?>" id="obchod"> 
    <!-- Vdaka echo OutputCheck($...) zostanu hodnoty v poliach, aj ked uzivatel nezada vsetky udaje na prvy pokus-->
    <label for="meno">Meno:</label> 
        <input type="text" name="Meno" placeholder="Meno" value="<?php echo outputCheck($meno) ?>" id="meno" >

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
        <input type="text" name="Dom" placeholder="Číslo Domu" value="<?php echo outputCheck($dom) ?>" id="dom">


    <input type="hidden" name="Sent"> <!-- ked sa form posle, vdaka name="Sent" skript vie, ze form bol odoslany -->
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
