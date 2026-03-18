<?php

    class Formule1 {
        private $speed;

        public function __construct(){
            $this->speed = 0;
        }

        public function drive(){
            $text = "Vroom vroom à " . $this->speed . " km/h. <br>";
            echo $text;
        }

        public function shiftGear($gear){
            if ($gear < 0) {
                throw new Exception("Vitesse invalide");
            }

            $this->speed += $gear;
        }
    };

    $myFormule1 = new Formule1();
    $myFormule1->drive();
    $myFormule1->shiftGear(1);
    $myFormule1->drive();
    $myFormule1->shiftGear(1);
    $myFormule1->drive();
    $myFormule1->shiftGear(1);
    $myFormule1->drive();
    $myFormule1->shiftGear(1);
    $myFormule1->drive();
    $myFormule1->shiftGear(1);
    $myFormule1->drive();

?>