<!--
 CSCI 6433 - Assignment 3
 Sep 8, 2026
 Mina Carbajal
-->
<!DOCTYPE html>
<html>
<head>
    <title>Budget Tracker</title>
</head>
<body>
<?php
echo "<h2>Budget Tracker</h2><hr>";
$expenses = array(116.29, 5.00, 23.65, 7.31, 3.50, 32.84, 83.14);
$budget = 200.00;
$dailyThreshold = 30.00;
$total = 0.00;
$daysOverBudget = 0;
foreach ($expenses as $index => $expense) {
    $dayNumber = $index + 1;
    $total += $expense;
    printf("<br>Day %d Expense: $%.2f", $dayNumber, $expense);
    if ($expense > $dailyThreshold) {
        echo " -> High spending day!";
        $daysOverBudget++;
    }
}
echo "<br><br>--- Summary ---<br>";
echo "Total Days Over $: " . $daysOverBudget . "<br>";
printf("Total Spent: $%.2f", $total);
if ($total <= $budget) {
    $leftOver = $budget - $total;
    printf("<br>Success: You've stayed under your budget. You have $%.2f left over!<br>", $leftOver);
} else {
    $exceededBy = $total - $budget;
    printf("<br>Alert: You exceeded your weekly budget of $%.2f by $%.2f!", $budget, $exceededBy);
}
?>
</body>
</html>