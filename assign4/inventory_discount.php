<!--
 CSCI 6433 - Assignment 4
 Sep 15, 2026
 Mina Carbajal
-->
<!DOCTYPE html>
<html>
<head>
    <title>E-commerce Mgmt System</title>
</head>
<body>
<?php
function applyDiscount(float $price, int $discountPercentage) {
    $discountAmount = $price * ($discountPercentage / 100);
    return $price - $discountAmount;
}
function restockItem(int &$currentStock, int $additionalStock) {
    $currentStock += $additionalStock;
}
$originalPrice = 275;
$currentStock = 5000;
$discount = 15;
$newStock = 300;
echo "--- Testing Pass-by-Value ---<br>";
echo "Original Price: $" . $originalPrice . "<br>";
$salePrice = applyDiscount($originalPrice, $discount);
echo "Sale Price (" . $discount . "% off): $" . $salePrice . "<br>";
echo "Verifying Original Price after function call: $" . $originalPrice . "<br><br>";
echo "--- Testing Pass-by-Reference ---<br>";
echo "Starting Stock: " . $currentStock . "<br>";
echo "Updating Stock: +" . $newStock . " new items...<br>";
restockItem($currentStock, $newStock);
echo "Updated Stock: " . $currentStock;
?>
</body>
</html>