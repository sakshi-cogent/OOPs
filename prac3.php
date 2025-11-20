<!-- interface  -->
<?php

interface PaymentGateway
{
    public function pay(float $amount);
    public function refund(float $amount);
}

class Paypal implements PaymentGateway
{
    public function pay(float $amount)
    {
        echo "$amount paid using PayPal <br>";
    }
    public function refund(float $amount)
    {
        echo "$amount refunded using PayPal <br>";
    }
}
class Stripe implements PaymentGateway
{
    public function pay(float $amount)
    {
        echo "$amount paid using Stripe <br>";
    }
    public function refund(float $amount)
    {
        echo "$amount refunded using Stripe <br>";
    }
}

$p1 = new Paypal;
$p1->pay(200);
$p1->refund(190);

$s1 = new Stripe;
$s1->pay(250);
$s1->refund(100);

?>