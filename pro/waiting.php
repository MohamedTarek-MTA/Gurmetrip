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
      <h1 class="display-5 fw-bold" style="color:greenyellow">Gurme<span style="color: aqua">Trip</span></h1>
    <div class="col-lg-6 mx-auto">
      <p class="lead mb-4">When You Reached click Reached button or Cancel</p>
      <form action="DBacceptTrip.php" method="post">
       <a href="payment.php" class="w-100 btn btn-lg btn-primary"  style="margin-top: 5px;" name="selected_driver">Reached</a>
       <a href="homePage.php" class="w-100 btn btn-lg btn-primary" style="margin-top: 5px;">Cancel</a>
       </form>
    </div>
  </div>
      

    </div>
    <div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="../pro/images/IMG-20230510-WA0004.jpg" class="d-block w-100" style="height: 700px;  width: 500px;" alt="Slide 1">
      <div class="container">
        <div class="carousel-caption text-start">
          <h1>Fast and reliable service</h1>
          <p>You would reach your destination with our fast drivers in a blink of an eye.</p>
        </div>
      </div>
    </div>
    <div class="carousel-item">
      <img src="../pro/images/WhatsApp Image 2023-05-09 at 22.25.55.jpg" style="height: 700px;  width: 500px;" class="d-block w-100" alt="Slide 2">
      <div class="container">
        <div class="carousel-caption">
          <h1>Hungry or do you  need an item ?</h1>
          <p>We deliver you a  variety of items from nearby restaurants and groceries.</p>
        </div>
      </div>
    </div>
    <div class="carousel-item">
      <img src="../pro/images/IMG-20230510-WA0003.jpg" style="height: 700px;  width: 500px;" class="d-block w-100" alt="Slide 3">
      <div class="container">
        <div class="carousel-caption text-end">
          <h1>Feels like a king in your own kingdom</h1>
          <p>The first  of our considerations is to maintain you comfort.</p>
        </div>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#myCarousel" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#myCarousel" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

      <br>
      <br>
      <div class="row  row-cols-1 row-cols-md-2 g-4">
      <div class="container marketing">
      <div class="col">
       
      </div>
      <footer class="py-3 my-4">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3">
      <li class="nav-item"><a href="homePage.php" class="nav-link px-2 text-muted">Home</a></li>
        <li class="nav-item"><a href="rate.php" class="nav-link px-2 text-muted">Rate</a></li>
        <li class="nav-item"><a href="aboutUs.php" class="nav-link px-2 text-muted">About</a></li>
        <li class="nav-item"><a href="index.php" class="nav-link px-2 text-muted">Log out</a></li>
    </ul>
    <p class="text-center text-muted">&copy; 2023 GurmeTrip</p>
  </footer>
    
    
    

  
</main>


    <script src="../pro/styles/assets/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../pro/styles/cheatsheet.js"></script>

      
  </body>
</html>

<?php


$server = "localhost";
$mysql_username = "admin";
$mysql_password = "admin";
$database = "gurmetrip";

$con = new mysqli($server , $mysql_username , $mysql_password , $database);

if($con->connect_error) 
{
    echo "Error connecting to server: <br>";
    exit();
}
if(isset($_POST['selected_driver']) && isset($_SESSION['start_time']) &&
isset($_SESSION['est_fare']) && isset($_SESSION['loc_street']) &&  isset($_SESSION['dis_street']) 
&& isset($_SESSION['num_of_passengers']) && isset($_SESSION['ride_type']) 
&& isset($_SESSION['request_trip_id']) && isset($_SESSION['request_trip_id']))
{

$selected_driver = $_POST['selected_driver'];
$_SESSION['selected_driver'] = $selected_driver;

$start_time = $_SESSION['start_time'];
$est_fare = $_SESSION['est_fare'];
$loc_street = $_SESSION['loc_street'];
$dis_street = $_SESSION['dis_street'];
$num_of_passengers = $_SESSION['num_of_passengers'];
$ride_type = $_SESSION['ride_type'];

$sql = "SELECT request_trip_id FROM request_trip WHERE start_time = '$start_time'
 AND est_fare = '$est_fare' AND loc_street = '$loc_street' AND dis_street = '$dis_street'
  AND num_of_passengers = '$num_of_passengers' AND ride_type = '$ride_type'";
$res = $con->query($sql);

if ($res && $res->num_rows > 0) 
{
  while ($row = $res->fetch_assoc())
  {
    $_SESSION['request_trip_id'] = $row['request_trip_id'];
  } 
}
else {
  echo "Error: ".$con->error;
  exit();
}

$request_trip_id = $_SESSION['request_trip_id'];
$driver_id = $_SESSION['selected_driver'];
$sent_by = $_SESSION['f_name']." ".$_SESSION['l_name'];
$passenger_loc = $_SESSION['loc_street'];
$recieve_time = $_SESSION['start_time'];

$sql = "INSERT INTO `recieves` (`driver_id`, `request_trip_id`, `sent_by`, `passenger_loc`, `recieve_time`)
VALUES ($driver_id, $request_trip_id, '$sent_by', '$passenger_loc', '$recieve_time')";

if ($con->query($sql) === TRUE) {
  // Data inserted successfully
 
  exit();
}
}
else {
  // Error inserting data

  exit();
}
 

?>
