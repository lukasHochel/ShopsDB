<?php

    header("X-Content-Type-Options: nosniff"); //prikazuje prehliadacu, aby pouzival bezpecne typy suboru
    header("X-Frame-Options: DENY"); //stránka sa nesmie zobraziť v žiadnom ráme, napr. iframe
    header("Content-Security-Policy: default-src 'self';"); //Povoluje obsah len z doveryhodnych zdrojov

    $conn = mysqli_connect("localhost", "pit", "pit", "shopsdb"); //pripojenie k databaze

    function outputCheck($input) { //funkcia pre bezpecne a ocistene zobrazenie dat vo forms a tabulke
        $input = stripslashes($input); //odstrani slash
        $input = trim($input); //odstrani medzery pred a za textom
        $input = htmlspecialchars($input); //zmeni nebezpecny text ako napr. <script> na bezpecny text, teda &ltscript$gt
        return $input; //vrati hodnotu          // nech sa nevykona
}
?>