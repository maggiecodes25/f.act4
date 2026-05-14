<!DOCTYPE html>
<html>
<body>
<!--
Lab 6: Password Checker
Objective: Validate input.

Instructions:
1. Create a fixed password: "admin123"
2. Compare with user input.
3. Display:
      o "Access Granted"
      o "Access Denied"
-->   

<form method="post">
    Enter your password: <input type="password" name="psw" required> <br><br>
    <input type="submit" value="Submit"> <br><br>
</form>


<?php
if($_SERVER["REQUEST_METHOD"] == "POST") {

$psw = $_POST["psw"];

if($psw == "admin123") {
 echo "Access Granted";
} else {
    echo "Access Denied";
}
}
?>

</body>
</html>