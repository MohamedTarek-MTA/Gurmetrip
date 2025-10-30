<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
    <meta name="generator" content="Hugo 0.108.0">
    <title>Signin Template · Bootstrap v5.3</title>

    <link rel="canonical" href="https://getbootstrap.com/docs/5.3/examples/sign-in/">

    

    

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
    <link href="../pro/styles/sign_in.css" rel="stylesheet">
  </head>
  <body class="text-center">
    
<main class="form-signin w-100 m-auto">
  <form action="DBdriver.php" method="post">
    <h1 class="h3 mb-3 fw-normal">Please sign in</h1>

    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="First name" required maxlength="20" name="Fname" autofocus>
      <label for="floatingInput">First name</label>
    </div>
    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="Last name" style="margin-top: 5px;" maxlength="20" name="Lname" required>
      <label for="floatingInput">Last name</label>
    </div>
    <div class="form-floating">
      <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com" style="margin-top: 5px;" required maxlength="30" name="email">
      <label for="floatingInput">Email address</label>
    </div>
    <div class="form-floating">
      <input type="password" class="form-control" id="floatingPassword" placeholder="Password" style="margin-top: 5px;" maxlength="20" minlength="8" required name="password">
      <label for="floatingPassword">Password</label>
    </div>
    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="Phone number" style="margin-top: 5px;" maxlength="11" required name="phoneNum">
      <label for="floatingInput">Phone number</label>
    </div>
    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="Licence Number" required maxlength="20" style="margin-top: 5px;" name="LicenceNumber" autofocus>
      <label for="floatingInput">Licence Number</label>
    </div>
    <br>
    <div class="checkbox mb-3">
      <label>
        <input type="checkbox" value="1" name="Car" > Car
      </label>
      <br>
      <label>
        <input type="checkbox" value="1" name="Motorcycle">Motorcycle
      </label>
    </div>
    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="Plate Number" style="margin-top: 5px;" maxlength="20" name="plate_num" required>
      <label for="floatingInput">Plate Number</label>
    </div>
    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="Model" style="margin-top: 5px;" maxlength="20" name="Model" required>
      <label for="floatingInput">Model</label>
    </div>
    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="Color" style="margin-top: 5px;" maxlength="20" name="Color" required>
      <label for="floatingInput">Color</label>
    </div>
    <div class="form-floating">
      <input type="text" class="form-control" id="floatingInput" placeholder="Capacity" style="margin-top: 5px;" maxlength="20" name="Capacity" required>
      <label for="floatingInput">Capacity</label>
    </div>
    
    <button class="w-100 btn btn-lg btn-primary" type="submit" style="margin-top: 5px;">Sign in</button>
    <button class="w-100 btn btn-lg btn-primary" type="reset" style="margin-top: 5px;">Reset</button>
    <p class="mt-5 mb-3 text-muted">&copy; 2017–2023</p>
  </form>
</main>


    
  </body>
</html>
