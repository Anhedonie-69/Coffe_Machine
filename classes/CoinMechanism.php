<?php

class CoinMechanism{

    private $price = 0;
    private $currencyTable = [200, 100, 50, 20, 10, 5];
    private $insertedMoney = 0;

    public function __construct(){

    }

    public function setPrice($value){
        $this->price = $value;
    }

    public function getCurrencyTable(){
        return $this->currencyTable;
    }

    public function setInsertedMoney($value){
        $this->insertedMoney = $value;
    }

    public function giveChange(){
        $change = $this->insertedMoney - $this->price;

        if($change <= 0) return[];

        $result = [];

        foreach($this->currencyTable as $coin){
            if($change >= $coin){
                $quantity = intdiv($change, $coin);
                $result[$coin] = $quantity;
                $change = $change % $coin;
            }
        }

        return $result;
    }

    public function clear(){
        $this->price = 0;
        $this->insertedMoney = 0;
    }
}

?>