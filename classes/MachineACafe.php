<?php

class MachineACafe{

    private $brand;
    private $isCoffee;
    private $sugar;
    private $isOn;
    private $coinMachine;

    public function __construct($brand){
        $this->brand = $brand;
        $this->coinMachine = new CoinMechanism();
    }

    public function allumage($isOn){
        $this->isOn = $isOn;
        echo $this->brand . " est en fonction. <br>";
    }

    public function mettreUneDosette(){
        $this->isCoffee = true;
        echo "J'ouvre le capo de la machine et je mets une dosette. <br>";
    }

    public function quantiteDeSucre($value){
        if($value < 0 || $value > 8){
            throw new Exception("Quantité invalide.");
        }
        $this->sugar = $value;
    }

    public function payer($value){
        if(!in_array($value, $this->coinMachine->getCurrencyTable())){
            throw new Exception("Pièce non acceptée.");
        }
        $this->coinMachine->setInsertedMoney($value);

        echo "Vous avez inséré : " . ($value / 100) . " € <br>";
    }

    public function faireDuCafe(){

        $this->coinMachine->setPrice(100);

        if(!$this->isOn){
            throw new Exception("La machine est éteinte.");
        }

        if(!$this->isCoffee){
            throw new Exception("Il n'y a pas de dosette");
        }

        if($this->sugar > 0) {
            echo $this->sugar . " portions de sucres sont ajoutées. <br>";
        }
        echo "Le café coule dans la tasse.<br>";

        $change = $this->coinMachine->giveChange();

        if(!empty($change)){
            echo "Monnaie rendue : <br>";

            foreach($change as $coin => $quantity){
                echo $quantity . " pièce(s) de " . ($coin/100) . "€ <br>";
            }
        }

        echo "Le café est prêt.<br>";

        $this->coinMachine->clear();
        $this->isCoffee = false;
    }

    public function eteindre(){
        $this->isOn = false;
        echo "La machine est éteinte.";
    }

}

?>