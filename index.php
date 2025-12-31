<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>L U M I N A Z</title>
  <link rel="stylesheet" href="style.css" />
  
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="icon" href="resourses/logo.png" />
</head>

<body class="body-log">
<div class="preloder" id="preloder"></div>

  <?php
  include "connection.php";
  ?>
  <div class="container" id="container">
    
    <div class="form-container register-container">
      <form>
        <h1 class="Stitle">Sign Up</h1>
        <div class="name">
          <div class="form-control">
            <input type="text" class="fname" id="fname" placeholder="First Name" />
           
            <span></span>
          </div>
          <div class="form-control ">
            <input type="text" class="lname" id="lname" placeholder="Last Name" />
            
            <span></span>
          </div>
        </div>
        <div class="name">
          <div class="form-control">
            <input type="email" id="email" placeholder="Email" />
            
            <span></span>
          </div>
          <div class="form-control ">
            <input type="text" id="mobile" placeholder="Mobile" />
            
            <span></span>
          </div>
        </div>
        <div class="name">
          <div class="form-control">
            <input type="password" id="password" placeholder="Password" />
            
            <span></span>
          </div>
          <div class="form-control">

            <select id="gender">
              <?php

              $rs = Database::search("SELECT * FROM `gender`");
              $num = $rs->num_rows;

              for ($x = 0; $x < $num; $x++) {
                $data = $rs->fetch_assoc();
              ?>

                <option value="<?php echo $data["gender_id"]; ?>">
                  <?php echo $data["gender_name"]; ?>
                </option>

              <?php
              }

              ?>
            </select>
            <small id="password-error"></small>
            <span></span>
          </div>
        </div>


        <button type="submit" onclick="signup();">Register</button>
        <span>or use your account</span>
        <div class="social-container">
          <a href="#" class="social"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="social"><i class="fa-brands fa-google"></i></a>
          <a href="#" class="social"><i class="fa-brands fa-tiktok"></i></a>
        </div>
      </form>
    </div>

    <div class="form-container login-container">
      <form class="form-lg">
        <h1>Login here.</h1>

        <?php
                            $email = "";
                            $password = "";

                            if (isset($_COOKIE["email"])) {
                                $email = $_COOKIE["email"];
                            }

                            if (isset($_COOKIE["password"])) {
                                $password = $_COOKIE["password"];
                            }
                            ?>

        <div class="form-control2">
          <input type="email" class="email-2" placeholder="Email" id="email5" value="<?php echo $email ;?>"/>
          <small class="email-error-2"></small>
          <span></span>
        </div>
        <div class="form-control2">
          <input type="password" class="password-2" placeholder="Password" id="password5"  value="<?php  echo $password ;?>"/>
          <small class="password-error-2"></small>
          <span></span>
        </div>

        <div class="content">
          <div class="checkbox">
            <input type="checkbox" name="checkbox" id="rememberMe" />
            <label for="">Remember me</label>
          </div>
          <div class="pass-link">
            <a href="#" onclick="forgotPassword();" >Forgot password</a>
          </div>
        </div>
       
        
        <button type="submit" onclick="signIn();" >Login</button>
        <span>Or use your account</span>
        <div class="social-container">
          <a href="#" class="social"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#" class="social"><i class="fa-brands fa-google"></i></a>
          <a href="#" class="social"><i class="fa-brands fa-tiktok"></i></a>
          <a href="adminSignin.php" class="social"><i class="fa fa-cog" aria-hidden="true"></i></a>

        </div>
      </form>
    </div>

    <div class="overlay-container">
      <div class="overlay">
        <div class="overlay-panel overlay-left">
          <h1 class="title">
            L U M I N A Z<br />
            Fashion House
          </h1>
          <p>If you have an account, login here </p>
          <button class="ghost" id="login">
            Login
            <i class="fa-solid fa-arrow-left"></i>
          </button>
        </div>

        <div class="overlay-panel overlay-right">
          <h1 class="title">
            L U M I N Z <br />

          </h1>
          <p>
            If you don'n have an account yet, join us and start your Shopping
          </p>
          <button class="ghost" id="register">
            Register
            <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
    </div>
    
  </div>


  <script>
    var loader = document.getElementById("preloder");

    window.addEventListener("load", function(){
        loader.style.display = "none";
    })
</script>
  
<script src="script.js"></script>
</body>



</html>