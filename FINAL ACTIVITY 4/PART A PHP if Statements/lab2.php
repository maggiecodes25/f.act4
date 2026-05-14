<!DOCTYPE html>
<html>
<body>
<!--
Lab 2: If-Else Statement
Objective: Handle two conditions.

Instructions:
1. Ask user to input a number.
2. Display:
       o "Positive number"
       o "Negative number"
-->   

<form method="post">
    Enter a number: <input type="number" name="num" required> <br><br>
    <input type="submit" value="Submit"> <br><br>
</form>


<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {

$num = $_POST["num"];

if($num > 0) {
 echo "Positive number";
} elseif ($num <0) {
 echo "Negative number";
} else {
    echo "Zero is neither positive nor negative";
}
}
?>

</body>
</html>