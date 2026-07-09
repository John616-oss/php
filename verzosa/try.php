<?php
$number1 = 10;
$number2 = 20;
$number3 = 30;
$number4 = 40;

$sum = $number1 + $number2;
$diff = $number3 - $number2;
$product = $number1 * $number4;
$div = $number4 / $number2;

echo " the sum of $number1 and $number2 is:".$sum. "<br>";
echo "the diff between $number3 and $number2 is:".$diff. "<br>";
echo "the product of $number1 and $number4 is:" .$product."<br>";
echo "the division of $number4 and $number2 is:" .$div."<Br>";

$total = $sum + $diff + $product + $div;
echo "the total of all result is:".$total. "<br>";

$average = $total / 4;
echo "the average of all result is:" .$average."<br>";

?>