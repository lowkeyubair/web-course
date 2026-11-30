<?php

echo "<h2>Multiplication Table of 5</h2>";
for ($i = 1; $i <= 10; $i++) {
    $result = 5 * $i;
    $type = ($result % 2 == 0) ? "even" : "odd";
    echo "5 x $i = $result ($type)<br>";
}
?>
