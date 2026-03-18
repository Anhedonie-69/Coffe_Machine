<?php
    session_start();

    /*include "exercices/exercice_1.php";
    include "exercices/exercice_2.php";*/
    include "classes/CoinMechanism.php";
    include "classes/MachineACafe.php";

    $machine = new MachineACafe("Senseo");

    $machine->allumage(true);
    $machine->mettreUneDosette();
    $machine->quantiteDeSucre(4);
    $machine->payer(200);
    $machine->faireDuCafe();
    $machine->eteindre();
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Machine à café</title>
</head>
<body>
    <h2>Machine à café</h2>

    <div id="screen"></div>

    <script src="assets/js/machine.js"></script>
</body>
</html>