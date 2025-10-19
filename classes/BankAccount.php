<?php

class BankAccount
{
    private $accountName;
    private $balance = 0;
    function __construct($name, $initialDeposit)
    {
        $this->accountName = $name;
        $this->balance = $initialDeposit;
    }

    //getter
    public function checkBalance()
    {
        return $this->accountName . " has " . $this->balance . " MMK";
    }

    //setter
    public function deposit($amount)
    {
        if($amount > 0){
            $this->balance += $amount;
        }
    }

    public function onlineDeposit($where, $amount){
        if($amount > 0){
            $this->balance += $amount;
            echo $this->accountName . " Deposited " . $this->balance . " MMK from " . $where;
        }
    }

    public function withdraw($amount){
        if($amount <= $this->balance){
            $this->balance -= $amount;
            echo $this->accountName . " Withdraw " . $this->balance . " MMK";
        }
    }

    public function transfar($to, $amount){
        if($amount <= $this->balance){
            $this->balance -= $amount;
            echo $this->accountName . " Transfer " . $amount . " MMK to " . $to;
        }
    }
}
