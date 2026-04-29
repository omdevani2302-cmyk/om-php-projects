<?php
// Define two 3x3 matrices
$A = array(
    array(1, 2, 3),
    array(4, 5, 6),
    array(7, 8, 9)
);

$B = array(
    array(9, 8, 7),
    array(6, 5, 4),
    array(3, 2, 1)
);

// Addition of matrices
echo "Addition of Matrices:<br>";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $sum[$i][$j] = $A[$i][$j] + $B[$i][$j];
        echo $sum[$i][$j] . " ";
    }
    echo "<br>";
}

// Multiplication of matrices
echo "<br>Multiplication of Matrices:<br>";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $mul[$i][$j] = 0;
        for ($k = 0; $k < 3; $k++) {
            $mul[$i][$j] += $A[$i][$k] * $B[$k][$j];
        }
        echo $mul[$i][$j] . " ";
    }
    echo "<br>";
}
?>