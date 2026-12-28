<?php

declare(strict_types=1);

// Name: Kwadwo Akore Oteng
// Student ID: 22493022
// Question 3: Polymorphism

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

function checkout(
    PaymentMethod $method,
    float $amount
): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

echo "CAMPUS SHOP CHECKOUT SYSTEM\n";
echo "===========================\n\n";

$amount = 200.00;

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB")
];

$totalFees = 0.0;

echo "PAYMENT RESULTS\n";
echo "---------------\n";

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n";

    $totalFees += $payment->getFee($amount);
}

echo "\nTotal payment fees: GHS "
    . number_format($totalFees, 2) . "\n";

// Invalid mobile money number test
echo "\nINVALID MOBILE MONEY TEST\n";
echo "-------------------------\n";

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );
} catch (InvalidArgumentException $e) {
    echo "Rejected: " . $e->getMessage() . "\n";
}

echo "\nEND OF CHECKOUT TEST\n";
