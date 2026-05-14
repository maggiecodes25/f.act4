<!DOCTYPE html>
<html>
<body>
   
<!--
Lab 15: Month Name Generator
Objective: Map numbers to names.

Instructions:
1. Input number (1–12).
2. Display month name.
-->

<form method="post">
    Enter a number (1-12): <input type="number" name="month" required> <br><br>
    <input type="submit" value="Submit"> <br><br>
</form>

<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {
$month = $_POST["month"];

switch ($month){
    case 1:
        echo "Today is January";
        break;
    case 2:
        echo "Today is February";
        break;
    case 3:
        echo "Today is March";
        break;
    case 4:
        echo "Today is April";
        break;
    case 5:
        echo "Today is May";
        break;
    case 6:
        echo "Today is June";
        break;
    case 7:
        echo "Today is July";
        break;
    case 8:
        echo "Today is August";
        break;
    case 9:
        echo "Today is September";
        break;
    case 10:
        echo "Today is October";
        break;
    case 11:
        echo "Today is November";
        break;
    case 12:
        echo "Today is December";
        break;
    default:
        echo "This number is not in the given range";
}
}
?>

</body>
</html>