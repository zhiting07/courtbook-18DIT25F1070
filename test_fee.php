<?php

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/src/Booking/FeeCalculator.php';

$courts = require __DIR__ . '/data/courts.php';

use App\Booking\FeeCalculator;

$calculator = new FeeCalculator($courts);

// Test 1: Normal rate
echo "Test 1 - Normal Rate: RM";
echo $calculator->calculateBookingFee('C01', '10:00', 1);
echo "<br>";

// Test 2: Peak rate
echo "Test 2 - Peak Rate: RM";
echo $calculator->calculateBookingFee('C01', '17:00', 1);
echo "<br>";

// Test 3: 10% discount
echo "Test 3 - 10% Discount: RM";
echo $calculator->calculateBookingFee('C01', '10:00', 3);
echo "<br>";

// Test 4: Invalid court ID
try {
    $calculator->calculateBookingFee('INVALID', '10:00', 1);
} catch (InvalidArgumentException $exception) {
    error_log(
        '[' . date('Y-m-d H:i:s') . '] ' . $exception->getMessage() . PHP_EOL,
        3,
        LOG_FILE
    );

    echo "Test 4 - Invalid Court: ";
    echo htmlspecialchars($exception->getMessage(), ENT_QUOTES, 'UTF-8');
}