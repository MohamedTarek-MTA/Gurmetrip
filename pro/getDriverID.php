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
$f_name = $_SESSION['f_name'];
$l_name = $_SESSION['l_name'];
$sql = "SELECT driver_id FROM driver WHERE f_name = '$f_name' and l_name = '$l_name'";
$res = $con->query($sql);
if($res->num_rows > 0 && $res == TRUE)
{
    while($row = $res->fetch_assoc())
    {
        $_SESSION['drv_id'] = $row['driver_id'];
    }
   
    exit();
}
else{
    echo "Error connecting to server";
}
$con->close();
?>

