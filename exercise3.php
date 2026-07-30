<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<h2> Simple Budget Calculator</h2>

<?php
$Totalbudget = 2000 ;
$Grocery = 900 ;
$Transport = 500;
$Entertainment = 450;
  
$RemainingBalance = $Totalbudget - ($Grocery + $Transport + $Entertainment);

echo "Remaining Balance is :" . $RemainingBalance;
?>

<br>

<h2> Age Category Check </h2>

<?php

$age = 20; 

if ($age < 12) {
    echo "Age: $age <br>";
    echo "Category: Child";
} elseif ($age >= 13 && $age <= 17) {
    echo "Age: $age <br>";
    echo "Category: Teen";
} elseif ($age >= 18 && $age <= 64) {
    echo "Age: $age <br>";
    echo "Category: Adult";
} else {
    echo "Age: $age <br>";
    echo "Category: Senior";
}

?>
<br>
<h2>Simple Interest Calculator</h2>

<?php

$principal = 10000;   
$rate = 5;            
$time = 3;           


$interest = ($principal * $rate * $time) / 100;

$total = $principal + $interest;

echo "Principal Amount: R" . $principal . "<br>";
echo "Interest Rate: " . $rate . "%<br>";
echo "Time Period: " . $time . " years<br><br>";

echo "Simple Interest: R" . $interest . "<br>";
echo "Total Amount: R" . $total;

?>
    
<h2>Voting Eligibility Checker</h2>

<?php

$age = 25;
$registeredToVote = true; 

if ($age >= 18 && $age <= 35 && $registeredToVote) {
    echo "Eligible to vote.";
} else {
    echo "Not eligible to vote.";
}

?>

<h2>Purchase Discount Calculator</h2>

<?php

$purchaseAmount = 800; 

if ($purchaseAmount > 1000) {
    $discount = 10;
} elseif ($purchaseAmount >= 500 && $purchaseAmount <= 999) {
    $discount = 5;
} elseif ($purchaseAmount >= 250 && $purchaseAmount <= 499) {
    $discount = 2;
} else {
    $discount = 0;
}

$discountAmount = ($purchaseAmount * $discount) / 100;
$finalAmount = $purchaseAmount - $discountAmount;

echo "Purchase Amount: R" . $purchaseAmount . "<br>";
echo "Discount: " . $discount . "%<br>";
echo "Discount Amount: R" . $discountAmount . "<br>";
echo "Final Amount to Pay: R" . $finalAmount;

?>


</body>
</html>