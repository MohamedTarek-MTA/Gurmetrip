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
    <title>Heroes · Bootstrap v5.3</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/heroes/">

    

    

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
    <link href="heroes.css" rel="stylesheet">
  </head>
  <body>
    
<main>
  <h1 class="visually-hidden">Heroes examples</h1>
  <div class="container">
    <header class="d-flex flex-wrap justify-content-center py-3 mb-4 border-bottom">
      <a  class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none">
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

  

  <div class="container col-xl-10 col-xxl-8 px-4 py-5">
    <div class="row align-items-center g-lg-5 py-5">
      <div class="col-lg-7 text-center text-lg-start">
      <h1 class="display-4 fw-bold lh-1 mb-3" style="color: greenyellow">Gurme<span style="color: aqua">Trip</span></h1>
        <p class="col-lg-10 fs-4">Check out.</p>
      </div>
      <div class="col-md-10 mx-auto col-lg-5">
        <form  class="p-4 p-md-5 border rounded-3 bg-light " method="post">
          <div class="form-floating mb-3">
            <input type="text" class="form-control" id="floatingInput" placeholder="card_name" name="card_name" required>
            <label for="floatingInput">Card name</label>
          </div>
          <div class="form-floating mb-3">
            <input type="text" class="form-control" id="floatingInput" placeholder="Card number"  maxlength="15" name="card_num" required>
            <label for="floatingInput">Card number</label>
          </div>
          <button class="w-100 btn btn-lg btn-primary" type="submit">Check out</button>
          
          <button class="w-100 btn btn-lg btn-primary" style="margin-top: 10px;" type="reset">Reset</button>
          
         
        </form>
      </div>
    </div>
  </div>
  <footer class="py-3 my-4">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3">
    <li class="nav-item"><a href="homePage.php" class="nav-link active" aria-current="page">Home</a></li>
        <li class="nav-item"><a href="rate.php" class="nav-link px-2 text-muted">Rate</a></li>
        <li class="nav-item"><a href="aboutUs.php" class="nav-link px-2 text-muted">About</a></li>
        <li class="nav-item"><a href="index.php" class="nav-link px-2 text-muted">Log out</a></li>
    </ul>
    <p class="text-center text-muted">&copy; 2023 GurmeTrip</p>
  </footer>
  

  
</main>


    <script src="../pro/styles/assets/dist/js/bootstrap.bundle.min.js"></script>

      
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
        if(isset($_SESSION['f_name']) && isset($_SESSION['l_name']) && 
        isset($_POST['card_name']) && isset($_POST['card_num']))
        {
            $f_name = $_SESSION['f_name'];
            $l_name = $_SESSION['l_name'];
            $card_name = $_POST['card_name'];
            $card_num = $_POST['card_num'];
        
       

        $sql = "SELECT * FROM card WHERE card_num = $card_num AND card_name = $card_name";
        
        $res = $con->query($sql);

        if ($res == true && $res->num_rows > 0) {
            while($row = $res->fetch_assoc())
            {
              $_SESSION['card_name'] = $row['card_name'];
              $_SESSION['card_num'] = $row['card_num'];
            }
              
          }
          if($_SESSION['card_name'] == $card_name && $_SESSION['card_num'] == $card_num)
          {
            header('location: homePage.php');
            exit();
          }
        }
       
?>