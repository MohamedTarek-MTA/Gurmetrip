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

$driver_id = $_SESSION['drv_id'];

$sql = "SELECT request_trip_id, sent_by 
FROM recieves
WHERE driver_id = $driver_id";

$res = $con->query($sql);

if($res->num_rows > 0 && $res == TRUE)
{
    while($row = $res->fetch_assoc())
    {
        $request_t_id[] = $row['request_trip_id'];
        $sentBy[] = $row['sent_by'];
    }
    
    exit();
}
else
{
    echo 'error';
}

$con->close();
?>
