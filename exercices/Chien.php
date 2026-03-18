<?php

    include "exercices/Mammifere.php";

    class Chien extends Mammifere {
        public function crie(){
            echo "J'aboie";
        }
    } 

?>