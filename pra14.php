<?php
// a) Generate a random number between given range
$min = 1;
$max = 1000;
$random = rand($min, $max);
echo " $random<br>";


// b) Convert decimal number to binary, octal and hexadecimal
$decimal = 25;
echo "Decimal Number: $decimal<br>";
echo "Binary: " . decbin($decimal) . "<br>";
echo "Octal: " . decoct($decimal) . "<br>";
echo "Hexadecimal: " . dechex($decimal) . "<br><br>";


// c) Display sin, cos and tan of given angle (in degrees)
$angle = 30;

// Convert degree to radian
$radian = deg2rad($angle);

echo "Angle: $angle degrees<br>";
echo "Sin: " . sin($radian) . "<br>";
echo "Cos: " . cos($radian) . "<br>";
echo "Tan: " . tan($radian). "<br>";
?>