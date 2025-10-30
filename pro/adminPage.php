<?php
session_start();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.108.0">
    <title>initial-scale</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/headers/">
    <link rel="stylesheet" href="style.css">

    

    

<link href="../pro/styles/assets/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
      .bd-placeholder-img {
        font-size: 1.125rem;
        text-anchor: middle;
        -webkit-user-select: none;
        -moz-user-select: none;
        user-select: none;
      }

      @media (min-width: 768px) {
        .bd-placeholder-img-lg {
          font-size: 3.5rem;
        }
      }

      .b-example-divider {
        height: 3rem;
        background-color: rgba(0, 0, 0, .1);
        border: solid rgba(0, 0, 0, .15);
        border-width: 1px 0;
        box-shadow: inset 0 .5em 1.5em rgba(0, 0, 0, .1), inset 0 .125em .5em rgba(0, 0, 0, .15);
      }

      .b-example-vr {
        flex-shrink: 0;
        width: 1.5rem;
        height: 100vh;
      }

      .bi {
        vertical-align: -.125em;
        fill: currentColor;
      }

      .nav-scroller {
        position: relative;
        z-index: 2;
        height: 2.75rem;
        overflow-y: hidden;
      }

      .nav-scroller .nav {
        display: flex;
        flex-wrap: nowrap;
        padding-bottom: 1rem;
        margin-top: -1px;
        overflow-x: auto;
        text-align: center;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
      }
    </style>

    
    <!-- Custom styles for this template -->
    <link href="headers.css" rel="stylesheet">
  </head>
  <body>
    


  <main>
  <h1 class="visually-hidden">Headers examples</h1>

  <div class="container">
    <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom">
      <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none">
        <svg class="bi me-2" width="40" height="32"><use xlink:href="#bootstrap"/></svg>
        <span class="fs-4">Welcome <?php if(isset($_SESSION['f_name']) && isset($_SESSION['l_name'])) echo $_SESSION['f_name']." ".$_SESSION['l_name'];?></span>
      </a>

      <ul class="nav nav-pills">
        <li class="nav-item"><a href="index.php" class="nav-link px-2 text-muted">Log out</a></li>
      </ul>
    </header>
  </div>

  <div>
  <div class="bd-example-snippet bd-code-snippet">
    <div class="bd-example">
        <img class="img-fluid" src="../pro/images/WhatsApp Image 2023-05-09 at 22.27.29.jpg" alt="Responsive image">
    </div>
    </div>
      <?php
      
        $server = "localhost";
        $mysql_username = "admin";
        $mysql_password = "admin";
        $database = "gurmetrip";

        $con = new mysqli($server, $mysql_username, $mysql_password, $database);

        if ($con->connect_error) {
            echo "Error connecting to server: <br>";
        }
        $sql = "SELECT * FROM request_trip
        INNER JOIN recieves
        ON recieves.request_trip_id = request_trip.request_trip_id";

        $res = $con->query($sql);
        if ($res == true && $res->num_rows > 0) {
            echo "<table border='1'>";
            echo "<tr><th>Request Trip ID</th><th>Pickup Location Street</th><th>Pickup Location City</th><th>Drop-off Location Street</th><th>Drop-off Location City</th><th>Start Time</th><th>End Time</th><th>Estimated Fare</th><th>Number of Passengers</th><th>Ride Type</th><th>Driver ID</th><th>Sent By</th><th>Accept</th><th>Request Grocery ID</th><th>Passenger Location</th><th>Receive Time</th></tr>";
            while($row = $res->fetch_assoc())
            {
                echo "<tr>";
                echo "<td>" . $row['request_trip_id'] . "</td>";
                echo "<td>" . $row['loc_street'] . "</td>";
                echo "<td>" . $row['loc_city'] . "</td>";
                echo "<td>" . $row['dis_street'] . "</td>";
                echo "<td>" . $row['dis_city'] . "</td>";
                echo "<td>" . $row['start_time'] . "</td>";
                echo "<td>" . $row['end_time'] . "</td>";
                echo "<td>" . $row['est_fare'] . "</td>";
                echo "<td>" . $row['num_of_passengers'] . "</td>";
                echo "<td>" . $row['ride_type'] . "</td>";
                echo "<td>" . $row['driver_id'] . "</td>";
                echo "<td>" . $row['sent_by'] . "</td>";
                echo "<td>" . $row['accept'] . "</td>";
                echo "<td>" . $row['request_grocery_id'] . "</td>";
                echo "<td>" . $row['passenger_loc'] . "</td>";
                echo "<td>" . $row['recieve_time'] . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "No results found";
        }
        
        $con->close();
      
      
      ?>

    </div>


    </main>


    <script src="../pro/styles/assets/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../pro/styles/cheatsheet.js"></script>

      
  </body>
</html>
