<!DOCTYPE html>
<html>
<body>
<!--
Lab 3: If-ElseIf Statement
Objective: Handle multiple conditions.

Instructions:
1. Input a student's grade.
2. Display:
      o  90–100 → Excellent
      o  80–89 → Good
      o  70–79 → Average
      o  Below 70 → Failed
-->   

<form method="post">
    Enter your grade: <input type="number" name="grd" required> <br><br>
    <input type="submit" value="Submit"> <br><br>
</form>


<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {

$grd = $_POST["grd"];

if($grd < 0 || $grd > 100) {
    echo "Invalid grade";
}
elseif($grd >= 90 && $grd <= 100) {
 echo "Excellent";
} elseif($grd >= 80 && $grd <= 89) {
 echo "Good";
} elseif($grd >= 70 && $grd <= 79) {
 echo "Average";
} else{
    echo "Failed";
} 
}
?>

</body>
</html>