<?php
session_start();
date_default_timezone_set('Africa/Cairo');
$server = "localhost";
$mysql_username = "admin";
$mysql_password = "admin";
$database = "gurmetrip";

$con = new mysqli($server , $mysql_username , $mysql_password , $database);

if($con->connect_error) 
{
    echo "Error connecting to server: <br>";
}
$loc_street = $_POST['loc_street'];
$loc_city = $_POST['loc_city'];
$num_of_passengers = $_POST['num_of_passengers'];
$ride_type = $_POST['ride_type'];
$dis_street = $_POST['dis_street'];
$dis_city = $_POST['dis_city'];
$start_time = date('Y-m-d H:i:s');
$est_fare = $_POST['est_fare'];

$_SESSION['start_time'] = $start_time;
$_SESSION['est_fare'] = $est_fare;
$_SESSION['dis_street'] = $dis_street;
$_SESSION['loc_street'] = $loc_street;
$_SESSION['ride_type'] = $ride_type;
$_SESSION['num_of_passengers'] = $num_of_passengers;

$sql = "INSERT INTO request_trip (loc_street,loc_city,num_of_passengers,ride_type,dis_street,dis_city , start_time , est_fare) 
                        VALUES ('$loc_street' , '$loc_city' , '$num_of_passengers' , '$ride_type' , '$dis_street' ,'$dis_city' , '$start_time' , '$est_fare' )";

if(!$con->query($sql))
{
    echo "Error inserting passenger data: " . $con->error;
    exit();
}

else
{
    header('Location: acceptTrip.php');
    exit();
}

?>