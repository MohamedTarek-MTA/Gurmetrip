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
$ACCEPT = $_POST['selected_driver'];
$driver_id = $_SESSION['selected_driver'];
$request_trip_id = $_SESSION['request_trip_id'];
$sent_by = $_SESSION['f_name']." ".$_SESSION['l_name'];
$_SESSION['sent_by'] = $sent_by;
$recive_time = $_SESSION['start_time'];


$sql = "INSERT INTO recieves (driver_id, request_trip_id , sent_by , recive_time)
 VALUES ('$driver_id', '$request_trip_id', '$sent_by', '$recive_time' WHERE accept = 0)";
 if(!$con->query($sql))
 {
     echo "Error inserting passenger data: " . $con->error;
     exit();
 }

$sql = "SELECT driver_id, request_trip_id , sent_by , recive_time , accept
FROM recieves WHERE driver_id = '$driver_id' AND request_trip_id = '$request_trip_id' 
AND sent_by = '$sent_by' AND recive_time = '$recive_time' AND accept = 1";

$res = $con->query($sql);

if ($res == true && $res->num_rows > 0) {
    header("location: homePage.php");
    exit();
}

else
{
    header("Location: waiting.php");
    exit();
}
