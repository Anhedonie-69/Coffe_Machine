<?php

    include "exercices/Animal.php";

    abstract class Mammifere extends Animal {
        public function infoPlus() {
            echo "Je suis un mammifère. <br>";
        }
    }

?>