<?php
session_start();
$server = "localhost";
$mysql_username = "admin";
$mysql_password = "admin";
$database = "gurmetrip";

$con = new mysqli($server , $mysql_username , $mysql_password , $database);

if($con->connect_error) 
{
    echo "Error connecting to server: <br>";
}

$card_num = $_POST['cardNum'];
$Fname = $_POST['Fname'];
$Lname = $_POST['Lname'];
$password = md5($_POST['password']);
$email = $_POST['email'];
$phone = $_POST['phoneNum'];

// Check if the card number already exists in the 'card' table
$sql = "SELECT card_num FROM card WHERE card_num = '$card_num'";
$result = $con->query($sql);

if ($result->num_rows == 0) {
    // The card number does not exist, so insert it into the 'card' table
    $sql = "INSERT INTO card (card_num) VALUES ('$card_num')";
    if (!$con->query($sql)) {
        // Error inserting card number
        echo "Error inserting card number: " . $con->error;
        exit();
    }
}

// Now that the card number exists in the 'card' table, insert the passenger data
$sql = "INSERT INTO passenger (f_name, l_name, password, email, mobile_no, card_num)
        VALUES ('$Fname', '$Lname', '$password', '$email', '$phone', '$card_num')";
if (!$con->query($sql)) {
    // Error inserting passenger data
    echo "Error inserting passenger data: " . $con->error;
    exit();
}

// Success - redirect to homepage
header('Location: homePage.php');
$_SESSION['Fname'] = $Fname;
exit();

?>