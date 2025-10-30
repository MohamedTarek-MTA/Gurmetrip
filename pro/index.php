<?php
session_start();
$server = "localhost";
$mysql_username = "admin";
$mysql_password = "admin";
$database = "gurmetrip";

$con = new mysqli($server, $mysql_username, $mysql_password, $database);

if ($con->connect_error) {
    echo "Error connecting to server: <br>";
}


if(isset($_POST['email']) && isset($_POST['Password'])) 
{
    $email = $_POST['email'];
    $password = md5($_POST['Password']);

    $sql = "SELECT f_name , l_name FROM passenger WHERE email LIKE '$email' AND password LIKE '$password'";

    $res = $con->query($sql);

    if ($res == true && $res->num_rows > 0) {
        while($row = $res->fetch_assoc())
        {
            $_SESSION['f_name'] = $row['f_name'];
            $_SESSION['l_name'] = $row['l_name'];
        }
        header('location: homePage.php');
        exit();
    } 

    elseif(isset($_POST['email']) && isset($_POST['Password']))
{
    $email = $_POST['email'];
    $password = md5($_POST['Password']);

    $sql = "SELECT f_name , l_name FROM driver WHERE email LIKE '$email' AND password LIKE '$password'";

    $res = $con->query($sql);

    if ($res == true && $res->num_rows > 0) {
        while($row = $res->fetch_assoc())
        {
            $_SESSION['df_name'] = $row['f_name'];
            $_SESSION['dl_name'] = $row['l_name'];
        }
        header('location: driverPage.php');
        exit();
    }
  else {
    header("Location: index.php");
    exit();
  }
}
}
$con->close();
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
      <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-dark text-decoration-none">
        <svg class="bi me-2" width="40" height="32"><use xlink:href="#bootstrap"/></svg>
        <span class="fs-4">Welcome Evreyone</span>
      </a>

      <ul class="nav nav-pills">
      <li class="nav-item"><a href="aboutUs.php" class="nav-link px-2 text-muted">About</a></li>
      </ul>
    </header>
  </div>

  

  <div class="container col-xl-10 col-xxl-8 px-4 py-5">
    <div class="row align-items-center g-lg-5 py-5">
      <div class="col-lg-7 text-center text-lg-start">
        <h1 class="display-4 fw-bold lh-1 mb-3" style="color: greenyellow">Gurme<span style="color: aqua">Trip</span></h1>
        <p class="col-lg-10 fs-4">Login to our website to experience the best service like never before.</p>
      </div>
      <div class="col-md-10 mx-auto col-lg-5">
        <form  class="p-4 p-md-5 border rounded-3 bg-light " method="post">
          <div class="form-floating mb-3">
            <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com" name="email" required>
            <label for="floatingInput">Email address</label>
          </div>
          <div class="form-floating mb-3">
            <input type="password" class="form-control" id="floatingPassword" placeholder="Password" minlength="8" maxlength="20" name="Password" required>
            <label for="floatingPassword">Password</label>
          </div>
          <button class="w-100 btn btn-lg btn-primary" type="submit">Login</button>
          
          <a href="../pro/forgetPassword.php" style="padding-top: 5px;">Forget password</a>
          <hr class="my-4">
          <a href="logAdmin.php" style="padding-top: 5px;">Login as Admin</a>
          <hr class="my-4">
          <small class="text-muted">By clicking Sign up, you agree to the terms of use.</small>
          <a class="w-100 btn btn-lg btn-primary" href="userType.php" style="margin-top: 5px;">Register</a>
        </form>
      </div>
    </div>
  </div>
  <footer class="py-3 my-4">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3">
      <li class="nav-item"><a href="aboutUs.php" class="nav-link px-2 text-muted">About</a></li>
    </ul>
    <p class="text-center text-muted">&copy; 2023 GormeTrip</p>
  </footer>
  

  
</main>


    <script src="../pro/styles/assets/dist/js/bootstrap.bundle.min.js"></script>

      
  </body>
</html>
