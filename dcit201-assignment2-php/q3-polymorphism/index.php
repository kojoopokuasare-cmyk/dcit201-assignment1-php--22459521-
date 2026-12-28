<?php
// Name: YOUR_FULL_NAME | Student ID: YOUR_STUDENT_ID | Question 3
declare(strict_types=1);

require_once __DIR__ . '/payments.php';

$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

printf("Total of all fees: GHS %.2f\n", $totalFees);

foreach (['244123456', '1244123456', '02441234AB'] as $number) {
    try {
        new MobileMoney(Network::Telecel, $number);
    } catch (InvalidArgumentException $e) {
        echo "Rejected $number: {$e->getMessage()}\n";
    }
}
