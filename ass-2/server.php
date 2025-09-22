<?php
$basePrice = 100;
$taxRate = 0.01;
$totalPrice = $basePrice * $taxRate;
echo $totalPrice;

$isPremiumUser = true;
echo "<br>";

if ($isPremiumUser) {
    echo "Welcome, you got the discount";
} else {
    echo "Discount isn't available";
}

$premiumAmount = 900;
echo "<br>";

if ($premiumAmount > 500) {
    echo "Got discount";
} else {
    echo "Discount isn't available";
}

echo "<br>";

$firstName = "Spectra";
$lastName = "Desk";

$appName = $firstName . ' ' . $lastName;
echo $appName;

echo "<br>";

$array1 = ["apple", "realmi", "poco"];
$array2 = ["apple", "poco", "realmi"];

$areArraysEqual = ($array1 == $array2);
var_dump($areArraysEqual);
echo "<br>";

if ($array1 == $array2) {
    echo "Arrays are same";
} else {
    echo "They are not same";
}
?>
