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

$sql = "SELECT user_id FROM passenger WHERE f_name = '$f_name' and l_name = '$l_name'";

$res = $con->query($sql);

if($res->num_rows > 0 && $res == TRUE)
{
    while($row = $res->fetch_assoc())
    {
        $_SESSION['user_id'] = $row['user_id'];
    }
}

$passenger_id = $_SESSION['user_id'];

if(isset($_POST['selected_grocery']) && isset($_POST['passenger_location'])) {
    $selected_grocery = array();
    $passenger_location = $_POST['passenger_location'];
    $_SESSION['passenger_location'] = $passenger_location;
    for($i = 0; $i <= 10; $i++) {
        if(isset($_POST['selected_grocery'][$i])) {
            $selected_grocery[$i] = $_POST['selected_grocery'][$i];
            $_SESSION['selected_grocery'][$i] = $selected_grocery[$i];
        } else {
            $selected_grocery[$i] = "";
        }
    }
}

foreach ($selected_grocery as $item) {
    if (!empty($item)) {
        $sql = "INSERT INTO request_grocery (passenger_id, passenger_location, selected)
                VALUES ('$passenger_id', '$passenger_location', '$item')";

        // execute the query
        if ($con->query($sql) === TRUE) {
            $request_grocery_id = $con->insert_id;
        } else {
            echo "Error: " . $sql . "<br>" . $con->error;
            exit();
        }
    }
}

if(isset($request_grocery_id)) {
    $_SESSION['request_grocery_id'] = $request_grocery_id;
    header('location: payment.php');
    exit(); 
} else {
    echo "Error: no grocery items selected";
    exit();
}


?>
