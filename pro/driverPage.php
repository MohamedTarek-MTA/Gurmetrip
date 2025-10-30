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
        <span class="fs-4">Welcome <?php if(isset($_SESSION['df_name']) && isset($_SESSION['dl_name'])) echo $_SESSION['df_name']." ".$_SESSION['dl_name'];?></span>
      </a>

      <ul class="nav nav-pills">
        <li class="nav-item"><a href="homePage.php" class="nav-link active" aria-current="page">Home</a></li>
        <li class="nav-item"><a href="rate.php" class="nav-link px-2 text-muted">Rate</a></li>
        <li class="nav-item"><a href="aboutUs.php" class="nav-link px-2 text-muted">About</a></li>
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


     
      <div class="px-4 py-5 my-5 text-center">
    <h1 class="display-5 fw-bold"></h1>
    <div class="col-lg-6 mx-auto">
      <form action="DBacceptTrip.php" method="post">
      <?php

                  $server = "localhost";
                  $mysql_username = "admin";
                  $mysql_password = "admin";
                  $database = "gurmetrip";
                  $con = new mysqli($server , $mysql_username , $mysql_password , $database);

                  if($con->connect_error) 
                  {
                      echo "Error connecting to server: <br>";
                  }
                  if($con->connect_error) 
                  {
                      echo "Error connecting to server: <br>";
                  }
                  $f_name = $_SESSION['df_name'];
                  $l_name = $_SESSION['dl_name'];
                  $sql = "SELECT driver_id FROM driver WHERE f_name = ? and l_name = ?";
                  $stmt = $con->prepare($sql);
                  $stmt->bind_param("ss", $f_name, $l_name);
                  $stmt->execute();
                  $res = $stmt->get_result();
                  if($res->num_rows > 0)
                  {
                      while($row = $res->fetch_assoc())
                      {
                          $_SESSION['drv_id'] = $row['driver_id'];
                      }
                  
                  }
                  else
                  {
                      echo "Error connecting to server";
                  }

                  $driver_id = $_SESSION['drv_id'];

                  $sql = "SELECT request_trip_id, sent_by 
                          FROM recieves
                          WHERE driver_id = ?";
                  $stmt = $con->prepare($sql);
                  $stmt->bind_param("i", $driver_id);
                  $stmt->execute();
                  $res = $stmt->get_result();

                  if($res->num_rows > 0)
                  {
                      $request_t_id = array();
                      $sentBy = array();
                      while($row = $res->fetch_assoc())
                      {
                          $request_t_id[] = $row['request_trip_id'];
                          $sentBy[] = $row['sent_by'];
                      }
                    
                  }
                  else
                  {
                      
                  }
                  
                  if(isset($request_t_id)) $request_trip_id = $request_t_id;
                  if(isset($_SESSION['drv_id']))  $driver_id = $_SESSION['drv_id'];
                  if(isset($sentBy))$sent_by = $sentBy;
                  $sql = "SELECT loc_street, loc_city, dis_street, dis_city, start_time, num_of_passengers, est_fare
                              FROM request_trip
                              INNER JOIN recieves ON request_trip.request_trip_id = recieves.request_trip_id
                              WHERE recieves.driver_id = ?";
                      $stmt = $con->prepare($sql);
                      $stmt->bind_param("i", $driver_id);
                      $stmt->execute();
                      $res = $stmt->get_result();


                      if($res == True && $res->num_rows > 0)
                      {
                          echo '<div class="radio mb-3">';
                          while($row = $res->fetch_assoc())
                          {
                              echo '<label>';
                              echo '<input type="radio" name="accepted" value="' . implode(',', $request_t_id) . '">';
                              echo ' from '.$row['loc_street'] . ' ' . $row['loc_city'] . ' - '.' to ' . $row['dis_street'] . ' ' . $row['dis_city'] . 
                                  ' -num_of_passengers- ' . $row['num_of_passengers'] . ' - est_fare - ' . $row['est_fare'] . '<br>';
                              echo '</label>';
                          }
                          echo '</div>';
                          echo ' <button class="w-100 btn btn-lg btn-primary" type="submit" style="margin-top: 5px;">Accept</button>';
                          echo ' <button class="w-100 btn btn-lg btn-primary" type="submit" style="margin-top: 5px;">Cancel</button>';
                          echo ' <a href="showGrocery.php" class="w-100 btn btn-lg btn-primary" type="submit" style="margin-top: 5px;">Show Grocery</a>';
                          exit();
                      }
                  else {
                    echo ' <a href="showGrocery.php" class="w-100 btn btn-lg btn-primary" type="submit" style="margin-top: 5px;">Show Grocery</a>';

                      echo 'No requests found.';
                  }
                  
         ?>
                  
         
         
       </form>
       
    </div>
  </div>
      

    
    
    
    
    

  
</main>


    <script src="../pro/styles/assets/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../pro/styles/cheatsheet.js"></script>

      
  </body>
</html>
