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


$Fname = $_POST['Fname'];
$Lname = $_POST['Lname'];
$password = md5($_POST['password']);
$email = $_POST['email'];
$phone = $_POST['phoneNum'];
$LicenceNumber = $_POST['LicenceNumber'];
$Car = $_POST['Car'];
$Motorcycle = $_POST['Motorcycle'];
$Model = $_POST['Model'];
$Color = $_POST['Color'];
$Capacity = $_POST['Capacity'];
$plate_num = $_POST['plate_num'];

$sql = "INSERT INTO vehicle (plate_num, color, car, moto, model, capacity)
        VALUES ('$plate_num', '$Color', '$Car', '$Motorcycle', '$Model', '$Capacity')";
if (!$con->query($sql)) {
    // Error inserting passenger data
    echo "Error inserting passenger data: " . $con->error;
    exit();
}


// Now that the card number exists in the 'card' table, insert the passenger data
$sql = "INSERT INTO driver (f_name, l_name, password, email, mobile_no , plate_num , d_lic_num)
        VALUES ('$Fname', '$Lname', '$password', '$email', '$phone' , '$plate_num' , '$LicenceNumber')";
if (!$con->query($sql)) {
    // Error inserting passenger data
    echo "Error inserting passenger data: " . $con->error;
    exit();
}



// Success - redirect to homepage
header('Location: driverPage.php');
$_SESSION['Fname'] = $Fname;
exit();

?>