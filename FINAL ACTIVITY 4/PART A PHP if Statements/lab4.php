<!DOCTYPE html>
<html>
<body>
<!--
Lab 4: Even or Odd Checker
Objective: Use modulus operator.

Instructions:
1. Input a number.
2. Check if even or odd.
-->   

<form method="post">
    Enter a number: <input type="number" name="num" required> <br><br>
    <input type="submit" value="Submit"> <br><br>
</form>


<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {

$num = $_POST["num"];

if($num % 2 == 0) {
 echo "Even number";
} else {
    echo "Odd number";
}
}
?>

</body>
</html>