<?php
class Bank
{
    private $accountNum;
    private $balance = 0;

    public function __construct($accountNum)
    {
        $this->accountNum = $accountNum;
    }

    public function deposit($amount)
    {
        $this->balance += $amount;
        echo "Deposited : " . $amount . "<br>";
        echo "Final Balance : " . $this->balance . "<br>";
    }

    public function withdraw($amount)
    {
        if ($this->balance <= $amount) {
            echo "Insufficient balance";
        } else {
            $this->balance -= $amount;
            echo "Withdraw : " . $amount . "<br>";
            echo "Final Balance : " . $this->balance . "<br>";
        }
    }
}
$c1 = new Bank(123);
$c1->deposit(500);
$c1->withdraw(100);
