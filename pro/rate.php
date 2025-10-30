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
      
      
    </div>
  </div>
    <div class="col-lg-6 mx-auto">
      <p class="lead mb-4">Quickly design and customize responsive mobile-first sites with Bootstrap, the world’s most popular front-end open source toolkit, featuring Sass variables and mixins, responsive grid system, extensive prebuilt components, and powerful JavaScript plugins.</p>
      <div>
      <form  method="post" style="text-align: center;">
      <div class="radio mb-3">
      <label>
        <input type="radio" value="1" name="rate" > STAR
      </label>
      <br>
      <label>
        <input type="radio" value="2" name="rate">2 STARS
      </label>
      <br>
      <label>
        <input type="radio" value="3" name="rate">3 STARS
      </label>
      <br>
      <label>
        <input type="radio" value="4" name="rate">4 STARS
      </label>
      <br>
      <label>
        <input type="radio" value="2" name="rate">5 STARS
      </label>
         </div>
         <button class="w-100 btn btn-lg btn-primary" type="submit" style="margin-top: 5px;">Rate</button>
       </form>
    </div>
  </div>
      

    </div>
    </div>





    <footer class="py-3 my-4">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3">
      <li class="nav-item"><a href="homePage.php" class="nav-link px-2 text-muted">Home</a></li>
      <li class="nav-item"><a href="rate.php" class="nav-link px-2 text-muted">Rate</a></li>
      <li class="nav-item"><a href="aboutUs.php" class="nav-link px-2 text-muted">About</a></li>
      <li class="nav-item"><a href="index.php" class="nav-link px-2 text-muted">Log out</a></li>
    </ul>
    <p class="text-center text-muted">&copy; 2022 Company, Inc</p>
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
}

if(isset($_SESSION['f_name']) && isset($_SESSION['l_name']))
{
    $f_name = $_SESSION['f_name'];
    $l_name = $_SESSION['l_name'];
}

if(isset($_SESSION['rate'])) {
  $rate = $_SESSION['rate'];

$sql = "UPDATE passenger SET overall_rating = '$rate' WHERE f_name LIKE '$f_name' AND l_name LIKE '$l_name'";

if (!$con->query($sql)) {
    // Error updating passenger data
    echo "Error updating passenger data: " . $con->error;
    exit();
}
}
?>