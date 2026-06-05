<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="author" content="Lukas">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="icon" type="image/png" href="images/favicon.png">
    <title>ShopsDB - Obchody</title>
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
<main>

<?php
include("connect.php"); //vykona skript v subore connect.php

if(!$conn) { //ak nie je pripojenie, skript skonci a vypise, aky problem nastal
    die("Pripojenie zlyhalo: ". mysqli_connect_error());
}

$search = isset($_GET["typed"]) ? mysqli_real_escape_string($conn, $_GET["typed"]) : ""; 
$show = mysqli_query($conn, "SELECT * FROM shopstb WHERE ID LIKE '%$search%'
                                                    OR Obchod LIKE '%$search%'
                                                    OR Meno LIKE '%$search%'
                                                    OR Priezvisko LIKE '%$search%'
                                                    OR Email LIKE '%$search%'
                                                    OR Tel LIKE '%$search%'
                                                    OR ICO LIKE '%$search%'
                                                    OR DIC LIKE '%$search%'
                                                    OR Mesto LIKE '%$search%'
                                                    OR Ulica LIKE '%$search%'
                                                    OR Dom LIKE '%$search%' ORDER BY Datum DESC");
//ak pouzivame vyhladavanie, tak sa pouzije text z inputu pre zobrazenie data, ak nie, tak sa zobrazia vsetky data, 
// na toto sluzi mysqli_query SELECT, pomocou ORDER BY Datum DESC sa data zobrazuju od najnovsich po najstarsie ?> 
<a href="create.php" class="pridaj-zaznam"><img src="images/add_to_cloud.png" alt="ikonka pre pridavanie zaznamov">
Pridaj záznam</a> <!-- link na create.php-->
<form method="GET" class="pridaj-zaznam-form"> <!-- form pre vyhladavanie -->
    <label for="typed" class="search-label"><img src="images/search.png" alt="search icon"><span>Hľadaj:</span></label>
        <input id="typed" type="text" name="typed" value="<?php echo outputCheck($search)?>">
    <input type="submit" value="Hľadaj">
</form>
<?php //ak su v databaze data, tak sa zobrazi tabulka
if(mysqli_num_rows($show) > 0)  {
    
    echo "<table><thead><tr>
        <th>ID</th>
        <th>Obchod</th>
        <th>Meno</th>
        <th>Priezvisko</th>
        <th>Email</th>
        <th>Tel. č.</th>
        <th>IČO</th>
        <th>DIČ</th>
        <th>Mesto</th>
        <th>Ulica</th>
        <th>Číslo Domu</th>
        <th>Dátum Pridania</th>
        </thead></tr>";
    
    while($row = mysqli_fetch_assoc($show)) { //zoberie associative array z databazy a nasledne vypise
        $date = date("d.m.Y H:i", strtotime($row['Datum'])); //prekonvertuje timestamp z databazy na slovensky format
        echo "<tr>
                <td>".outputCheck($row['ID'])."</td> 
                <td>".outputCheck($row['Obchod'])."</td>
                <td>".outputCheck($row['Meno'])."</td>
                <td>".outputCheck($row['Priezvisko'])."</td>
                <td>".outputCheck($row['Email'])."</td>
                <td>".outputCheck($row['Tel'])."</td>
                <td>".outputCheck($row['ICO'])."</td>
                <td>".outputCheck($row['DIC'])."</td>
                <td>".outputCheck($row['Mesto'])."</td>
                <td>".outputCheck($row['Ulica'])."</td>
                <td>".outputCheck($row['Dom'])."</td>
                <td>".outputCheck($date)."</td>
                <td><a href='update.php?ID=".$row['ID']."'><img src='images/edit.png'></a></td>
                <td><a href='delete.php?ID=".$row['ID']."'><img src='images/delete.png'></a></td>
            </tr>";
    } // vypis dat
    echo "</table>";
}
else { //ak v databaze nie su ziadne data, vypise nasledujucu spravu
    echo "Neexistujú žiadne údaje.";
} 
?>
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